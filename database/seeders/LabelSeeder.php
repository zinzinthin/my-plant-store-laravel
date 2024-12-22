<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Label;
class LabelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
        foreach ($labels as $label) {
            Label::factory()->create($label);
        }
    }
}
