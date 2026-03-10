<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = collect(['livre', 'Jeux video', 'Film']);
        $categories->each(fn ($category)=> Category::create([
            'name' => $category,
            'slug' =>Str::slug($category),
        ]));
    }
}
