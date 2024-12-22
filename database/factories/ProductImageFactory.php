<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductImage>
 */
class ProductImageFactory extends Factory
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
            // 'image_url' => $this->images[rand(0,15)],
            // 'product_id' => Product::factory(),
        ];
    }
}
