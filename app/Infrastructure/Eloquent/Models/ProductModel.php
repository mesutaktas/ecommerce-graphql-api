<?php

namespace App\Infrastructure\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    
    protected $fillable = [
        'name',
        'description', 
        'price',
        'stock',
        'brand',
        'attributes'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'attributes' => 'array'
    ];
}