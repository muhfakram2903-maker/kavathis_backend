<?php

namespace Database\Seeders;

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
        // Admin User
        User::firstOrCreate(
            ['email' => 'admin@kavathis.com'],
            [
                'name' => 'Admin Kavathis',
                'password' => bcrypt('password123'),
                'role' => 'admin',
            ]
        );

        // Customer User
        User::firstOrCreate(
            ['email' => 'customer@gmail.com'],
            [
                'name' => 'Customer Demo',
                'password' => bcrypt('password123'),
                'role' => 'customer',
            ]
        );

        // Hotel
        $hotel = \App\Models\Hotel::firstOrCreate(
            ['slug' => 'kavathis-hotel-jakarta'],
            [
                'name' => 'KavaThis Hotel Jakarta',
                'description' => 'Hotel mewah dan nyaman dengan pemandangan kota Jakarta yang indah. Cocok untuk liburan keluarga maupun perjalanan bisnis.',
                'address' => 'Jl. Jendral Sudirman No. 1, Jakarta Pusat',
                'city' => 'Jakarta Pusat',
                'province' => 'DKI Jakarta',
                'zip_code' => '10220',
                'rating' => 4.8,
            ]
        );

        // Rooms
        \App\Models\Room::firstOrCreate(
            ['slug' => 'kamar-standar-kavathis'],
            [
                'hotel_id' => $hotel->id,
                'name' => 'Kamar Standar',
                'type' => 'Standard',
                'description' => 'Kamar standar yang nyaman dengan fasilitas lengkap, cocok untuk pelancong tunggal atau pasangan.',
                'price_per_night' => 500000,
                'capacity_adults' => 2,
                'capacity_children' => 1,
                'total_rooms' => 20,
            ]
        );

        \App\Models\Room::firstOrCreate(
            ['slug' => 'kamar-unggul-kavathis'],
            [
                'hotel_id' => $hotel->id,
                'name' => 'Kamar Unggul',
                'type' => 'Superior',
                'description' => 'Kamar luas dengan jendela besar menghadap pemandangan kota. Dilengkapi dengan meja kerja.',
                'price_per_night' => 850000,
                'capacity_adults' => 2,
                'capacity_children' => 2,
                'total_rooms' => 10,
            ]
        );

        \App\Models\Room::firstOrCreate(
            ['slug' => 'kamar-mewah-kavathis'],
            [
                'hotel_id' => $hotel->id,
                'name' => 'Kamar Mewah',
                'type' => 'Deluxe',
                'description' => 'Kamar premium dengan tempat tidur king size, balkon pribadi, dan bathtub mewah.',
                'price_per_night' => 1500000,
                'capacity_adults' => 2,
                'capacity_children' => 2,
                'total_rooms' => 5,
            ]
        );
    }
}
