<?php

namespace Database\Seeders;

use App\Models\produk;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'alamat' => 'Jakarta',
            'email' => 'test@example.com',
        ]);
        produk::factory()->create([
            'nama' => 'AGV',
            'deskripsi' => 'Keamanan helm mencapai 100% untuk keselamatan anda',
            'harga' => 5000000,
            'discount' => 5,
            'price' => 5000000 - (5000000*(5/100)),
            'gambar' => 'agv.jpg'
        ]);
        produk::factory()->create([
            'nama' => 'HJC',
            'deskripsi' => 'Standar keamanan spanyol untuk keselamatan berkendara anda',
            'harga' => 3500000,
            'discount' => 2,
            'price' => 3500000 - (3500000*(2/100)),
            'gambar' => 'agv.jpg'
        ]);
    }
}
