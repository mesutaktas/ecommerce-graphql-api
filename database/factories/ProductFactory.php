<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $brands = ['Apple', 'Samsung', 'Sony', 'Nike', 'Adidas', 'Canon', 'Dell', 'HP', 'Lenovo', 'Microsoft'];
        $categories = ['Electronics', 'Clothing', 'Sports', 'Books', 'Home & Garden', 'Automotive', 'Health & Beauty'];
        
        $price = $this->faker->randomFloat(2, 10, 2000);
        $stock = $this->faker->numberBetween(0, 100);
        
        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(3),
            'price' => $price,
            'stock' => $stock,
            'brand' => $this->faker->randomElement($brands),
            'in_stock' => $stock > 0,
            'attributes' => [
                'category' => $this->faker->randomElement($categories),
                'weight' => $this->faker->randomFloat(2, 0.1, 10) . 'kg',
                'dimensions' => [
                    'length' => $this->faker->numberBetween(10, 100),
                    'width' => $this->faker->numberBetween(10, 100),
                    'height' => $this->faker->numberBetween(5, 50),
                ],
                'color' => $this->faker->colorName(),
                'material' => $this->faker->randomElement(['Plastic', 'Metal', 'Wood', 'Glass', 'Fabric', 'Leather']),
            ],
        ];
    }

    /**
     * Indicate that the product is out of stock.
     */
    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => 0,
            'in_stock' => false,
        ]);
    }

    /**
     * Indicate that the product has low stock.
     */
    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => $this->faker->numberBetween(1, 5),
            'in_stock' => true,
        ]);
    }

    /**
     * Indicate that the product is expensive.
     */
    public function expensive(): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => $this->faker->randomFloat(2, 1000, 5000),
        ]);
    }

    /**
     * Indicate that the product is cheap.
     */
    public function cheap(): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => $this->faker->randomFloat(2, 5, 50),
        ]);
    }
}