<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::query()->first();
        if (!$category) {
            $category = Category::query()->create([
                'name' => 'Món chính',
                'slug' => 'mon-chinh',
                'is_active' => true,
            ]);
        }

        $items = [
            ['name' => 'Phở bò đặc biệt', 'price' => 65000],
            ['name' => 'Bún chả Hà Nội', 'price' => 55000],
            ['name' => 'Cơm gà xối mỡ', 'price' => 50000],
        ];

        foreach ($items as $it) {
            MenuItem::firstOrCreate(
                ['slug' => Str::slug($it['name'])],
                [
                    'category_id' => $category->id,
                    'name' => $it['name'],
                    'price' => $it['price'],
                    'is_available' => true,
                ]
            );
        }
    }
}


