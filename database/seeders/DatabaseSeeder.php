<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use Database\Seeders\RoomTypeFacilitySeeder;
use Database\Seeders\RoomTypeSeeder;
use Database\Seeders\FacilitySeeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

//         User::factory(10)->create();
//        User::factory()->create([
//            'name' => 'Owner One',
//            'email' => 'owner1@owner.com',
//            'password' => bcrypt('Admin@123'),
//        ]);
////
        User::factory()->create([
            'name' => 'Owner Two',
            'email' => 'owner2@owner.com',
            'password' => bcrypt('Admin@123'),
        ]);
//
//        User::factory()->create([
//            'name' => 'Owner Three',
//            'email' => 'owner3@owner.com',
//            'password' => bcrypt('Admin@123'),
//        ]);
//        s

//            $this->call([
//              RoomTypeSeeder::class,
//                CountryCitySeeder::class,
//                FacilitySeeder::class,
//                RoomTypeFacilitySeeder::class,
//            ]);
        }
    }
