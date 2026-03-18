<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $categories = [
            ['name' => 'Khai Vị', 'slug' => 'appetizer'],
            ['name' => 'Mì Cay', 'slug' => 'spicy'],
            ['name' => 'Đồ Uống', 'slug' => 'drink'],
            ['name' => 'Lẩu', 'slug' => 'hotpot'],
            ['name' => 'Tokbokki', 'slug' => 'tokbokki'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }
}
