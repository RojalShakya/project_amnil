<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    //
    protected $fillable = ['country_id','city_name'];
    public function country(){
        return $this->belongsTo(Country::class);
    }
    public function rooms(){
        return $this->hasMany(Room::class);
    }
}
