<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    $this->call([
      TypeSeeder::class,
      CategorySeeder::class,
      LabelSeeder::class,
      CollectionSeeder::class,
      LifespanSeeder::class,
      SizeSeeder::class,
      DiscountSeeder::class,
      BannerSeeder::class,
      TagSeeder::class,
      ProductSeeder::class,
    ]);

    Author::factory()->count(5)->create();

    //$products = Product::factory()->count(50)->create();

    //create product by inserting images and sizes
    // $products->each(function ($product) {
    //   ProductImage::factory()->count(rand(1, 5))->create([
    //     'product_id' => $product->id,
    //   ]);
      // attach used for inserting an record to pivot table(many to many relationship)
      // $product->sizes()->attach(

      //   Size::all()->random(rand(1, 2))->pluck('id')->toArray()
      // );
      // DB::table('product_size')->insert([
      //   'product_id' => $product->id,
      //   'size_id' => rand(1, 3),
      //   'is_active' => 1,
      //   'created_at' => now(),
      //   'updated_at' => now(),
      // ]);
    //});
  }
}


/*
Fake data is inserted by databaseSeeder
Faker library->factory->modelseed->dbseed (or)
factory->modelseed->dbseed (or)
modelseed->dbseed (0r)
Faker library->factory->dbseed (or)
factory->dbseed (or)
dbseed 
*/