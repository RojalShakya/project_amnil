<?php

namespace App\Http\Requests\Hotel;

use phpDocumentor\Reflection\Types\Integer;
use Spatie\LaravelData\Data;

class CreateRoomRequest extends Data{
    public function __construct(

        public int $room_type_id,
        public string $number,
        public bool $is_available,
        public int $city_id,
    ){

    }
}
