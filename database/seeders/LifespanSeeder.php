<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lifespan;
class LifespanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lifespans = [
            ['duration' => 'less than 6 months'],
            ['duration' => 'between 6 months and 1 year'],
            ['duration' => 'between 1 year and 2 years'],
            ['duration' => '2 year and above'],
        ];
        foreach ($lifespans as $lifespan) {
            Lifespan::factory()->create($lifespan);
        }
    }
}
