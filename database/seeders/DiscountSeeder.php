<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Discount;
use Carbon\Carbon;

class DiscountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $discounts = [
            [
                'percentage' => 50,
                'start_date' => Carbon::createFromFormat('Y-m-d H:i:s','2024-12-24 12:00:00'),
                'end_date' => Carbon::createFromFormat('Y-m-d H:i:s','2024-12-31 12:00:00'),
                'status' => 1
            ],
            [
                'description' => 'new year sale',
                'percentage' => 30,
                'start_date' => Carbon::createFromFormat('Y-m-d H:i:s','2024-12-28 12:00:00'),
                'end_date' => Carbon::createFromFormat('Y-m-d H:i:s','2025-1-2 12:00:00'),
                'status' => 1
            ],
            [
                'description' => 'special sale',
                'percentage' => 30,
                'start_date' => Carbon::createFromFormat('Y-m-d H:i:s','2025-1-1 12:00:00'),
                'end_date' => Carbon::createFromFormat('Y-m-d H:i:s','2025-1-5 12:00:00'),
                'status' => 1
            ],


        ];
        foreach ($discounts as $discount) {
            Discount::factory()->create($discount);
        }
    }
}
