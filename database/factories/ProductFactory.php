<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cover' => $this->faker->imageUrl(),
            'name' => $this->faker->name,
            'price' => rand(1,100)*1000,
            'description' => $this->faker->paragraph(10,true),
            'detail' => $this->faker->paragraph(25,true),
            'in_stock' => rand(0,100),

            'category_id' => rand(1,10),
            'product_type_id' => rand(1,3),
            'lifespan_id' => rand(1,4),
            'size_id' => rand(1,3),
            
            'collection_id' => rand(1,5),
            'discount_id' => $this->faker->optional()->numberBetween(1,2),
            
        ];
    }
}
