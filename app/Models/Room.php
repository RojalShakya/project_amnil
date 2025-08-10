<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    //
protected $fillable=['room_type_id','number','is_available','city_id'];


public function city(){
    return $this->belongsTo(City::class);
}
public function roomType(){
    return $$this->belongsTo(RoomType::class);
}

}
