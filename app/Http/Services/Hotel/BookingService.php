<?php
namespace App\Http\Services\Hotel;
 use App\Http\Requests\Hotel\BrowseRoomRequest;
 use App\Http\Resources\ListRoomsResource;
 use App\Models\Room;
 use App\Models\RoomType;
 use http\Client\Request;
 use Illuminate\Database\Eloquent\Builder;

 class BookingService {

     public function index(){
            $query=RoomType::query();
            $rooms=RoomType::whereHas('rooms',function($query){
                $query->where('is_available',1)->count();
            });


//            $roomType=RoomType::with(['facilities','rooms'])->get();

            return ListRoomsResource::collection($roomType);

     }
     public function searchHotels(BrowseRoomRequest $request)
     {

         $roomTypes=RoomType::query()
             ->whereHas('rooms',function(Builder $query)use($request){
                 $query->where('is_available',1);
                 if($request->city_id){
                     $query->where('city_id',$request->city_id);
                 }
                 if($request->room_type_id){
                     $query->where('room_type_id',$request->room_type_id);
                 }
                 if($request->country){
                     $query->whereHas('city.country',function($q)use($request){
                         $q->where('country_name',$request->country);
                     });
                 }
             })->withCount([
                 'rooms'=>function($q){
                 $q->where('is_available',1);
                 }

             ])->get();
        return ListRoomsResource::collection($roomTypes);

     }
 }
