<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        $name = $this->faker->unique()->sentence(3);
        $price = $this->faker->randomFloat(2, 100, 1000) * 1000; // 100k - 1M
        $salePrice = $this->faker->boolean(50) ? $price * 0.8 : null; // 50% chance of sale

        return [
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'price' => $price,
            'sale_price' => $salePrice,
            'description' => $this->faker->paragraphs(3, true),
            'stock' => $this->faker->numberBetween(10, 100),
            'status' => $this->faker->boolean(90),
        ];
    }
}
