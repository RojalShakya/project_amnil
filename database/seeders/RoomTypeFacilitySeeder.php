<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;
use App\Models\Facility;

class RoomTypeFacilitySeeder extends Seeder
{
    public function run()
    {
        $roomTypes = RoomType::all();
        $facilities = Facility::all();

        // Attach random facilities to each room type
        foreach ($roomTypes as $roomType) {
            $roomType->facilities()->sync($facilities->random(rand(2, 4))->pluck('id')->toArray());
        }
    }
}

