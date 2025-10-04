<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 50 products with various states
        Product::factory(30)->create();
        
        // Create some out of stock products
        Product::factory(5)->outOfStock()->create();
        
        // Create some low stock products
        Product::factory(5)->lowStock()->create();
        
        // Create some expensive products
        Product::factory(5)->expensive()->create();
        
        // Create some cheap products
        Product::factory(5)->cheap()->create();
        
        // Create specific products for testing
        Product::factory()->create([
            'name' => 'iPhone 15 Pro',
            'description' => 'Latest iPhone with advanced camera system and A17 Pro chip.',
            'price' => 999.99,
            'stock' => 25,
            'brand' => 'Apple',
            'in_stock' => true,
            'attributes' => [
                'category' => 'Electronics',
                'color' => 'Natural Titanium',
                'storage' => '128GB',
                'screen_size' => '6.1 inches',
                'camera' => '48MP Main Camera',
            ],
        ]);
        
        Product::factory()->create([
            'name' => 'Samsung Galaxy S24 Ultra',
            'description' => 'Premium Android smartphone with S Pen and advanced AI features.',
            'price' => 1199.99,
            'stock' => 15,
            'brand' => 'Samsung',
            'in_stock' => true,
            'attributes' => [
                'category' => 'Electronics',
                'color' => 'Titanium Black',
                'storage' => '256GB',
                'screen_size' => '6.8 inches',
                'camera' => '200MP Main Camera',
            ],
        ]);
        
        Product::factory()->create([
            'name' => 'Nike Air Max 270',
            'description' => 'Comfortable running shoes with Max Air cushioning.',
            'price' => 150.00,
            'stock' => 40,
            'brand' => 'Nike',
            'in_stock' => true,
            'attributes' => [
                'category' => 'Sports',
                'color' => 'Black/White',
                'size' => 'Various',
                'material' => 'Mesh and Synthetic',
                'type' => 'Running Shoes',
            ],
        ]);
    }
}