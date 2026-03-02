<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure some categories exist
        if (Category::count() === 0) {
            Category::factory()->count(5)->create();
        }

        // 2. Create 8 products WITH variants
        $withVariants = Product::factory()->count(8)->create();
        foreach ($withVariants as $product) {
            // Create 3-5 variants for each product
            $variantCount = rand(3, 5);
            for ($i = 0; $i < $variantCount; $i++) {
                ProductVariant::factory()->create([
                    'product_id' => $product->id,
                    'price' => $product->price + (rand(-10, 10) * 10000), // Slightly different price
                    'sale_price' => $product->sale_price ? $product->sale_price * 0.9 : null,
                ]);
            }
        }

        // 3. Create 2 products WITHOUT variants
        Product::factory()->count(2)->create()->each(function ($product) {
            $product->update([
                'name' => 'Single ' . $product->name,
            ]);
        });
    }
}
