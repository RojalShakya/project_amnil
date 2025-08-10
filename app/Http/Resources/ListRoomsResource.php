<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListRoomsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
      return [
          'room_type'=>$this->name,
          'price'=>$this->price,
          'facilities'=>$this->facilities->pluck('name'),
          'available_rooms'=>[
              'count'=>$this->rooms->count(),
               'rooms'=>RoomResource::collection($this->rooms)

          ],
      ];

    }
}
