<?php

namespace App\Http\Controllers;

use App\Models\FashionModel;

class FashionModelController extends Controller
{
    public function index()
    {
        $models = FashionModel::latest()->get();
        return view('models', compact('models'));
    }

    public function show(int $id)
    {
        $model = FashionModel::findOrFail($id);
        return view('model_show', compact('model'));
    }
}
