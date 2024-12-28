<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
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
        
        return [
            'title' => $faker->sentence(3),
            'description' => $faker->paragraph(3),
            'detail' => $faker->paragraph(rand(15,30)),
            'collection_id' => rand(1,3),
            // 'detail' => implode("\n \n",$faker->paragraphs(rand(3,5))),

            'author_id' => rand(1,5),
        ];
    }
}
