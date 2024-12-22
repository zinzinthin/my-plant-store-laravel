<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Flower',
                'logo' => 'assets/images/icons/flower.jpeg',
                'parent_id' => null,
            ],
            [
                'name' => 'Seeds',
                'logo' => 'assets/images/icons/rice.png',
                'parent_id' => null,
            ],
            [
                'name' => 'Vegetables',
                'logo' => 'assets/images/icons/vegetable.webp',
                'parent_id' => null,
            ],
            [
                'name' => 'Fruits',
                'logo' => 'assets/images/icons/fruit.png',
                'parent_id' => '3',
            ],
            [
                'name' => 'Leafy greens',
                'logo' => 'assets/images/icons/leaf.webp',
                'parent_id' => '3',
            ],
            [
                'name' => 'Trees',
                'logo' => 'assets/images/icons/trees.png',
                'parent_id' => null,
            ],
            [
                'name' => 'Drupes',
                'logo' => 'assets/images/icons/mango.jpeg',
                'parent_id' => '6',
            ],
            [
                'name' => 'Timber',
                'logo' => 'assets/images/icons/trees.jpeg',
                'parent_id' => '6',
            ],
            [
                'name' => 'Hardwoods',
                'logo' => 'assets/images/icons/hardwood.jpeg',
                'parent_id' => '8',
            ],
            [
                'name' => 'Softwoods',
                'logo' => 'assets/images/icons/softwood.jpeg',
                'parent_id' => '8',
            ],
        ];
        foreach ($categories as $category) {
            Category::factory()->create($category);
        }
    }
}
