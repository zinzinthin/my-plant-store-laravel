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
   public $images = [
        'assets/images/chile.png',
        'assets/images/durian.jpg',
        'assets/images/eggplant.webp',
        'assets/images/flower.jpg',
        'assets/images/flower.webp',
        'assets/images/jackfruit.jpg',
        'assets/images/lime.jpeg',
        'assets/images/lime.webp',
        'assets/images/lime1.jpeg',
        'assets/images/mango.webp',
        'assets/images/onion.jpeg',
        'assets/images/plant-health.jpg',
        'assets/images/plant-indoor.webp',
        'assets/images/plant-office.jpg',
        'assets/images/rice.jpg',
        'assets/images/rose.webp',
    ];
    public function definition(): array
    {
        return [
            'cover' =>$this->images[rand(0,15)],
            'name' => $this->faker->name,
            'price' => rand(1,100)*1000,
            'description' => $this->faker->paragraph(10,true),
            'detail' => $this->faker->paragraph(25,true),
            'in_stock' => rand(0,100),

            'category_id' => rand(1,10),
            'product_type_id' => rand(1,3),
            'lifespan_id' => rand(1,4),
            'size_id' => rand(1,3),
            
            'collection_id' => rand(1,4),
            'discount_id' => $this->faker->optional()->numberBetween(1,2),
            
        ];
    }
}
