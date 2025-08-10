<?php

namespace App\Http\Requests\Hotel;

use Spatie\LaravelData\Data;

class BrowseRoomRequest extends Data{
    public function __construct(
        public ?int $city_id,
        public int $room_type_id,
        public string $country
    ){

    }
}
