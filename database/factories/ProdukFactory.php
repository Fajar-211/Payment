<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\produk>
 */
class ProdukFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'deskripsi' => fake()->sentence(),
            'harga' => fake()->numberBetween(1000, 10000),
            'discount' => fake()->numberBetween(1,10),
            'price' => fake()->numberBetween(1,10),
            'gambar' => fake()->sentence(),
        ];
    }
}
