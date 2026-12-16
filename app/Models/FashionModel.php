<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FashionModel extends Model
{
    protected $fillable = [
        'name',
        'height',
        'weight',
        'main_image',
        'gallery',
    ];

    protected $casts = [
        'gallery' => 'array',
    ];
}
