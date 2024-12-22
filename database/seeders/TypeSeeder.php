<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Type;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Flowers',
                'description' => "",
            ],
            [
                'name' => 'Seasonal Plants',
                'description' => "plants that take one season of lifetime"
            ],
            [
                'name' => 'Long Lived Plants',
                'description' => 'plants that live long time'
            ],
        ];

        foreach ($types as $type) {
            Type::factory()->create($type);
        }
    }
}
