<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\City;

class CountryCitySeeder extends Seeder
{
    public function run()
    {
        $countries = [
            [
                'country_name' => 'Nepal',
                'country_code' => 'NP',
                'cities' => ['Kathmandu', 'Pokhara', 'Lalitpur']
            ],
            [
                'country_name' => 'India',
                'country_code' => 'IN',
                'cities' => ['Delhi', 'Mumbai', 'Kolkata']
            ],
            [
                'country_name' => 'United States',
                'country_code' => 'US',
                'cities' => ['New York', 'Los Angeles', 'Chicago']
            ],
            [
                'country_name' => 'United Kingdom',
                'country_code' => 'GB',
                'cities' => ['London', 'Manchester', 'Birmingham']
            ],
        ];

        foreach ($countries as $data) {
            $country = Country::create([
                'country_name' => $data['country_name'],
                'country_code' => $data['country_code'],
            ]);

            foreach ($data['cities'] as $cityName) {
                City::create([
                    'city_name' => $cityName,
                    'country_id' => $country->id,
                ]);
            }
        }
    }
}
