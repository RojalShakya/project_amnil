<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hotel\CreateRoomRequest;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    //
    public function showList(){
        $rooms = RoomType::with('rooms')->get();
        return response()->json($rooms);
    }
    public function createRoom(CreateRoomRequest $request){

        try{
            $room=Room::create([
                'room_type_id'=>$request->room_type_id,
                'number'=>$request->number,
                'is_available'=>$request->is_available,
                'city_id'=>$request->city_id
            ]);

            return response()->json($room);
        }catch(\Exception $e){
            throw $e;
        }
    }
    public function availableRooms(){
        $available=Room::where('is_available',1)->get();
        return response()->json($available);

    }
    public function addFacilities(Request $request){
        try{
            DB::beginTransaction();
            $roomType=RoomType::create([
                'name'=>$request->name,
                'price'=>$request->price
            ]);
            $roomType->facilities()->attach($request->facility_ids);
            return response()->json([
                'message'=>'Room type successfully created',
                'room_type'=>$roomType->load('facilities'),
            ]);
        }catch (\Exception $e){
            throw $e;
        }

    }
}
