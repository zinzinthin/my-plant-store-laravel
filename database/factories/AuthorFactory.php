<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Factory as Faker;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Author>
 */
class AuthorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $profiles = scandir(public_path('assets/images/authors/'));
        $faker = Faker::create();
        return [
            'profile_url' => "assets/images/authors/" . $profiles[rand(2,count($profiles)-1)],
            'name' => $faker->name(),
            'email' => $faker->email(),
            'phone' => $faker->phoneNumber(),
            'bio' => $faker->paragraph(3),
        ];
    }
}
