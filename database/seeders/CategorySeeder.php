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
                'name' => 'flowers',
                'logo' => 'assets/images/icons/flower.jpeg',
                'parent_id' => null,
            ],
            [
                'name' => 'seeds',
                'logo' => 'assets/images/icons/rice.png',
                'parent_id' => null,
            ],
            [
                'name' => 'vegetables',
                'logo' => 'assets/images/icons/vegetable.webp',
                'parent_id' => null,
            ],
            [
                'name' => 'fruits',
                'logo' => 'assets/images/icons/fruit.png',
                'parent_id' => '3',
            ],
            [
                'name' => 'leaves',
                'logo' => 'assets/images/icons/leaf.webp',
                'parent_id' => '3',
            ],
            [
                'name' => 'trees',
                'logo' => 'assets/images/icons/trees.png',
                'parent_id' => null,
            ],
            [
                'name' => 'drupes',
                'logo' => 'assets/images/icons/mango.jpeg',
                'parent_id' => '6',
            ],
            [
                'name' => 'timber',
                'logo' => 'assets/images/icons/trees.jpeg',
                'parent_id' => '6',
            ],
            [
                'name' => 'hardwoods',
                'logo' => 'assets/images/icons/hardwood.jpeg',
                'parent_id' => '8',
            ],
            [
                'name' => 'softwoods',
                'logo' => 'assets/images/icons/softwood.jpeg',
                'parent_id' => '8',
            ],
        ];
        foreach ($categories as $category) {
            Category::factory()->create($category);
        }
    }
}
