<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            //1
            [
                'name' => 'vines',
                'description' => 'climbing or trailing plants with long, flexible stems'
            ],
            //2
            [
                'name' => 'herbs',
                'description' => 'nown-woody plants with soft,green stems'
            ],
            //3
            [
                'name' => 'shrubs',
                'description' => 'woody plants with multiple stems, generally shorter than trees'
            ],
            //4
            [
                'name' => 'sour',
            ],
            //5
            [
                'name' => 'forest trees',
            ],

            //6
            [
                'name' => 'fruits'
            ],

            //7
            [
                'name' => 'leaves',
            ],
            //8
            [
                'name' => 'beans'
            ],
            //9
            [
                'name' => 'flowers'
            ],
            //10
            [
                'name' => 'bitter'
            ],
            //11
            [
                'name' => 'seeds'
            ],
            //12
            [
                'name' => 'white',
            ],


        ];
        foreach ($tags as $tag) {
            Tag::factory()->create($tag);
        }
    }
}
