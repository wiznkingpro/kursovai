<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\FashionModel;
use App\Models\Order;
use App\Models\Product;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $search = trim($request->input('search', ''));

        $articles = Article::when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(5, ['*'], 'articles_page')
            ->withQueryString();

        $models = FashionModel::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(5, ['*'], 'models_page')
            ->withQueryString();

        $products = Product::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(5, ['*'], 'products_page')
            ->withQueryString();

        $orders = Order::when($search, function ($query, $search) {
                $query->where('customer_name', 'like', "%{$search}%")
                      ->orWhere('customer_email', 'like', "%{$search}%")
                      ->orWhere('customer_phone', 'like', "%{$search}%")
                      ->orWhere('id', $search);
            })
            ->latest()
            ->paginate(5, ['*'], 'orders_page')
            ->withQueryString();

        $subscribers = Subscriber::when($search, function ($query, $search) {
                $query->where('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(5, ['*'], 'subscribers_page')
            ->withQueryString();

        return view('admin.dashboard', compact(
            'articles',
            'models',
            'products',
            'orders',
            'subscribers',
            'search'
        ));
    }

    public function storeArticle(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'title.max' => 'Заголовок статьи не должен превышать 80 символов.',
        ]);

        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/img'), $filename);

        $slug = Str::slug($data['title']) . '-' . rand(100, 999);
        $txtPath = 'articles/' . $slug . '.txt';
        Storage::disk('local')->put($txtPath, $data['content']);

        Article::create([
            'title' => $data['title'],
            'slug' => $slug,
            'category' => $data['category'],
            'excerpt' => $data['excerpt'],
            'content' => $txtPath,
            'image' => '/assets/img/' . $filename,
            'is_featured' => $request->has('is_featured'),
            'published_at' => now(),
        ]);

        return back()->with('success', 'Статья опубликована, текст сохранён в .txt файл!');
    }

    public function editArticle(Article $article)
    {
        return view('admin.edit_article', compact('article'));
    }

    public function updateArticle(Request $request, Article $article)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'title.max' => 'Заголовок статьи не должен превышать 80 символов.',
        ]);

        $rawPath = $article->getRawOriginal('content');
        $txtPath = ($rawPath && str_ends_with($rawPath, '.txt'))
            ? $rawPath
            : 'articles/' . $article->slug . '.txt';

        Storage::disk('local')->put($txtPath, $data['content']);

        $imagePath = $article->image;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img'), $filename);
            $imagePath = '/assets/img/' . $filename;
        }

        $article->update([
            'title' => $data['title'],
            'category' => $data['category'],
            'excerpt' => $data['excerpt'],
            'content' => $txtPath,
            'image' => $imagePath,
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Статья и её .txt файл успешно обновлены!');
    }

    public function deleteArticle(Article $article)
    {
        $rawPath = $article->getRawOriginal('content');
        if ($rawPath && str_ends_with($rawPath, '.txt') && Storage::disk('local')->exists($rawPath)) {
            Storage::disk('local')->delete($rawPath);
        }

        $article->delete();
        return back()->with('success', 'Статья и её текстовый файл удалены.');
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:magazines,clothes'],
            'price' => ['required', 'integer', 'min:1', 'gt:0'],
            'description' => ['required', 'string'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'price.min' => 'Цена товара должна быть положительным числом больше нуля.',
            'price.gt' => 'Цена товара должна быть больше 0$.',
        ]);

        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/img'), $filename);

        Product::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . rand(100, 999),
            'category' => $data['category'],
            'price' => abs((int) $data['price']),
            'description' => $data['description'],
            'image' => '/assets/img/' . $filename,
        ]);

        return back()->with('success', 'Товар добавлен в магазин!');
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Товар удалён.');
    }

    public function storeModel(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'height' => ['required', 'string', 'max:50'],
            'weight' => ['required', 'string', 'max:50'],
            'main_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $file = $request->file('main_image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/img'), $filename);

        FashionModel::create([
            'name' => $data['name'],
            'height' => $data['height'],
            'weight' => $data['weight'],
            'main_image' => '/assets/img/' . $filename,
            'gallery' => ['/assets/img/' . $filename],
        ]);

        return back()->with('success', 'Модель добавлена в базу!');
    }

    public function deleteModel(FashionModel $model)
    {
        $model->delete();
        return back()->with('success', 'Модель удалена.');
    }

    public function storeAdmin(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'email.unique' => 'Администратор с таким email уже существует.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Новый администратор создан!');
    }
}
