<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RoomType;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RoomType::insert([
            ['name' => 'Single Room', 'price' => 100,'max_guests' => 2,'number'=>2],
            ['name' => 'Double Room', 'price' => 150,'max_guests' => 4,'number'=>1],
            ['name' => 'Deluxe Suite', 'price' => 250,'max_guests' => 6,'number'=>3],
        ]);
    }
}
