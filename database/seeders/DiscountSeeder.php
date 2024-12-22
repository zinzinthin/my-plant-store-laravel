<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Discount;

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
        foreach ($discounts as $discount) {
            Discount::factory()->create($discount);
        }
    }
}
