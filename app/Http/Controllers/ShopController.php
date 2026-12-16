<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ShopController extends Controller
{
    public function index()
    {
        $magazines = Product::where('category', 'magazines')->get();
        $clothes = Product::where('category', 'clothes')->get();

        return view('shop', compact('magazines', 'clothes'));
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        return view('product', compact('product'));
    }
}
