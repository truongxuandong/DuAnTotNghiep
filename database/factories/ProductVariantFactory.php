<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $color = $this->faker->safeColorName();
        $size = $this->faker->randomElement(['S', 'M', 'L', 'XL', 'XXL']);
        
        return [
            'product_id' => Product::factory(),
            'sku' => strtoupper(Str::random(10)),
            'price' => $this->faker->randomFloat(2, 50, 2000) * 1000,
            'sale_price' => null,
            'stock' => $this->faker->numberBetween(0, 50),
            'attributes' => [
                'name' => "Màu " . ucwords($color) . ", " . $size,
                'color' => ucwords($color),
                'size' => $size,
            ],
            'status' => true,
        ];
    }
}
