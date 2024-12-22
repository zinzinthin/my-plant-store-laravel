<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Collection;
class CollectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
        foreach ($collections as $collection) {
            Collection::factory()->create($collection);
        }
    }
}
