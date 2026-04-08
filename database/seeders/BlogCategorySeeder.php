<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $requiredCategories = [
            'Sport',
            'Jobs',
            'Healthy',
            'Finance',
            'News',
            'Academics',
            'science',
            'tech-tips',
            'Nature',
        ];

        $requiredSlugs = array_map(fn($name) => Str::slug($name), $requiredCategories);

        // 1. Ensure required categories exist
        foreach ($requiredCategories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        // 2. Soft delete categories not in the required list
        Category::whereNotIn('slug', $requiredSlugs)->delete();

        // Note: If you want to permanently delete them, use forceDelete()
        // Category::whereNotIn('slug', $requiredSlugs)->forceDelete();
    }
}
