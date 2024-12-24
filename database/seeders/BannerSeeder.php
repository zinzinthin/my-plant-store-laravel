<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Banner;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
                'title' => 'Specail Offer',
                'description' => 'Hello, testing 1, 2, 3...',
                'status' => '1',
                'discount_id' => '3'
            ],
        ];
        foreach ($banners as $banner) {
            Banner::factory()->create($banner);
        }
    }
}
