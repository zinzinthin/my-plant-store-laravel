<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductType;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $types = [
            [
                'name' => 'Flower',
                'description' => "",
              ],
              [
                'name' => 'Annual',
                'description' => "plants that take one season of lifetime"
              ],
              [
                'name' => 'Penerrial',
                'description' => 'plants that live long time'
              ],
            ];

        foreach($types as $type){
            ProductType::factory()->create($type);
        }

        Product::factory()->count(30)->create();

        ProductImage::factory()->count(50)->create();

             
    }
}
