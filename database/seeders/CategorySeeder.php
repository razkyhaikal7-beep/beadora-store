<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'Accessories Gelang',
            'Kalung',
            'Cincin',
            'Anting',
            'Non-Wearable',
            'Bouquet',
            'Flowers',
            'Snack',
            'Money',
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
            ]);
        }
    }
}