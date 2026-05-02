<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->words(3, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . uniqid(),
            'description' => $this->faker->paragraphs(3, true),
            'price' => $this->faker->randomFloat(2, 10, 500),
            'sale_price' => $this->faker->optional(0.3)->randomFloat(2, 5, 400),
            'sku' => strtoupper($this->faker->bothify('SKU-#####')),
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'featured_image' => 'products/sample.jpg', // You'll need to add sample images
            'category' => $this->faker->randomElement(['Electronics', 'Clothing', 'Books', 'Home & Garden']),
            'tags' => $this->faker->randomElements(['new', 'popular', 'sale', 'featured'], 2),
            'is_active' => true,
            'is_featured' => $this->faker->boolean(20),
        ];
    }
}
