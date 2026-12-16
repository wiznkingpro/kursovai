<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $featured = Article::where('is_featured', true)->latest('published_at')->first();
        $articles = Article::latest('published_at')->take(15)->get();
        $products = Product::where('category', 'magazines')->take(3)->get();

        return view('home', compact('featured', 'articles', 'products'));
    }

    public function fashion()
    {
        $articles = Article::where('category', 'Мода')->latest('published_at')->get();
        return view('fashion', compact('articles'));
    }

    public function show(string $slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        return view('article', compact('article'));
    }

    public function search(Request $request)
    {
        $query = mb_strtolower(trim($request->input('q', '')));

        $articles = Article::latest('published_at')->get()->filter(function ($article) use ($query) {
            return str_contains(mb_strtolower($article->title), $query)
                || str_contains(mb_strtolower($article->excerpt ?? ''), $query)
                || str_contains(mb_strtolower($article->content), $query);
        });

        return view('search', compact('articles', 'query'));
    }
}
