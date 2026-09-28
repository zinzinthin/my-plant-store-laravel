<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {   
        $faker = Faker::create();
        
        $title = $faker->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.$faker->unique()->numerify('###'),
            'description' => $faker->paragraph(3),
            'detail' => $faker->paragraph(rand(15,30)),
            'collection_id' => \App\Models\Collection::query()->inRandomOrder()->value('id'),
            // 'detail' => implode("\n \n",$faker->paragraphs(rand(3,5))),

            'author_id' => rand(1,5),
        ];
    }
}
