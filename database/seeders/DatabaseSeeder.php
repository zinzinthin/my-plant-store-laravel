<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Label;
use App\Models\Type;
use App\Models\Collection;
use App\Models\Lifespan;
use App\Models\Size;
use App\Models\Discount;
use App\Models\Banner;
use Database\Factories\SizeFactory;
use Illuminate\Support\Facades\DB;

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

    $labels = [
      [
        'name' => 'Big Sale'
      ],

      [
        'name' => 'Hot'
      ],

      [
        'name' => 'Top Seller'
      ],

      [
        'name' => 'Free Shipping'
      ],

      [
        'name' => 'Special Offer'
      ],

      [
        'name' => 'Limited Edition'
      ],

    ];

    $collections = [
      [
        'cover' => 'assets/images/plant-health.jpg',
        'name' => 'Healths',
        'label_id' => '1'
      ],
      [
        'cover' => 'assets/images/banner.webp',
        'name' => 'Outdoor',
        'label_id' => '2'
      ],
      [
        'cover' => 'assets/images/plant-office.jpg',
        'name' => 'Indoor',
        'label_id' => '3'
      ],

      [
        'cover' => 'assets/images/smallplant.jpeg',
        'name' => 'Medicinal',
        'label_id' => '5'
      ],

    ];

    $lifespans = [
      ['duration' => 'less than 6 months'],
      ['duration' => '1 year'],
      ['duration' => '2 year'],
      ['duration' => '3 year and above'],
    ];

    $sizes = [
      ['size' => 'small'],
      ['size' => 'medium'],
      ['size' => 'large'],
    ];

    $discounts = [
      [
        'percentage' => 50,
        'start_date' => '2024-12-20',
        'end_date' => '2024-12-27',
        'status' => 1
      ],
      [
        'description' => 'Discount for 30 % Off',
        'percentage' => 30,
        'start_date' => '2024-12-28',
        'end_date' => '2025-1-1',
        'status' => 1
      ],


    ];

    $banners = [
      [
        'cover' => 'assets/images/christmas_sale.png',
        'title' => 'Christmas Sale',
        'description' => 'kkk',
        'status' => '1',
        'discount_id' => '1'
      ],
      [
        'cover' => 'assets/images/newyearsale.png',
        'title' => 'New Year Sale',
        'description' => 'kaaa',
        'status' => '1',
        'discount_id' => '2'
      ],
      [
        'cover' => 'assets/images/smallplant.jpeg',
        'title' => 'Example Banner',
        'description' => 'Hello, testing 1, 2, 3...',
        'status' => '1',
      ],
    ];

    foreach ($types as $type) {
      Type::factory()->create($type);
    }

    foreach ($categories as $category) {
      Category::factory()->create($category);
    }

    foreach ($labels as $label) {
      Label::factory()->create($label);
    }

    foreach ($collections as $collection) {
      Collection::factory()->create($collection);
    }

    foreach ($lifespans as $lifespan) {
      Lifespan::factory()->create($lifespan);
    }

    foreach ($sizes as $size) {
      Size::factory()->create($size);
    }

    foreach ($discounts as $discount) {
      Discount::factory()->create($discount);
    }

    foreach ($banners as $banner) {
      Banner::factory()->create($banner);
    }

    $products = Product::factory()->count(50)->create();

    //create product by inserting images and sizes
    $products->each(function ($product) {
      ProductImage::factory()->count(rand(1, 5))->create([
        'product_id' => $product->id,
      ]);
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
    });
  }
}
