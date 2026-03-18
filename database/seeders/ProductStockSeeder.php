<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductStockSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->chunkById(100, function ($products): void {
            foreach ($products as $product) {
                $stock = random_int(10, 100);

                $product->update([
                    'stock' => $stock,
                ]);

                $defaultVariant = $product->variants()->first();

                if ($defaultVariant) {
                    $defaultVariant->update([
                        'stock_quantity' => $stock,
                    ]);

                    continue;
                }

                ProductVariant::query()->create([
                    'product_id' => $product->id,
                    'sku' => 'SKU-DEFAULT-'.$product->id,
                    'name' => 'Mặc định',
                    'price_adjustment' => 0,
                    'stock_quantity' => $stock,
                ]);
            }
        });
    }
}
