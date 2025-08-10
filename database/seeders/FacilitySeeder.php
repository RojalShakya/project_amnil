<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;

class FacilitySeeder extends Seeder
{
public function run()
{
    Facility::insert([
    ['name' => 'WiFi', 'price_modifier' => 0],
    ['name' => 'Air Conditioning', 'price_modifier' => 10],
    ['name' => 'Breakfast Included', 'price_modifier' => 20],
    ['name' => 'Swimming Pool Access', 'price_modifier' => 15],
    ['name' => 'Room Heater', 'price_modifier' => 5],
]);
}
}
