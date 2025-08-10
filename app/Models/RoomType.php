<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class RoomType extends Model
{
    protected $table = 'room_types';
    protected $fillable = ['name','price','max_guests'];
    public function facilities(): BelongsToMany{
        return $this->belongsToMany(Facility::class);

    }
    public function rooms(){
        return $this->hasMany(Room::class);
    }

}
