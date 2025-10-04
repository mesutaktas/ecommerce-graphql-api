<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'brand',
        'in_stock',
        'attributes',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'attributes' => 'array',
        'in_stock' => 'boolean',
    ];

    protected function inStock(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->stock > 0
        );
    }

    public function updateStock($quantity)
    {
        $this->decrement('stock', $quantity);
        
        if ($this->stock <= 0) {
            $this->update(['in_stock' => false]);
        }
    }
}