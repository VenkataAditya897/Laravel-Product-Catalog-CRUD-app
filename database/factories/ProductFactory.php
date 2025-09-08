<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(mt_rand(1,4), true); // 1-4 words
        $price = $this->faker->randomFloat(2, 0.5, 2000); // 0.50 - 2000.00
        $stock = $this->faker->numberBetween(0, 500);

        return [
            'sku' => strtoupper($this->faker->bothify('??-#####')), // e.g. AB-12345
            'name' => ucfirst($name),
            'slug' => Str::slug($name) . '-' . $this->faker->unique()->bothify('??##'),
            'description' => $this->faker->optional(0.6)->paragraphs(mt_rand(1,3), true),
            'price' => number_format($price, 2, '.', ''),
            'stock' => $stock,
            'image' => null,
            'is_active' => $this->faker->boolean(80), // 80% active
        ];
    }
}
