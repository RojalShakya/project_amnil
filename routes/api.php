<?php


use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Hotel\BookingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');
Route::post('/login',[\App\Http\Controllers\ApiAuth\AuthController::class,'login']);

Route::get('/show-list',[\App\Http\Controllers\Hotel\RoomController::class,'showList']);
Route::post('/create-room',[\App\Http\Controllers\Hotel\RoomController::class,'createRoom']);
Route::get('/available-room',[\App\Http\Controllers\Hotel\RoomController::class,'availableRooms']);

Route::post('/add-facility',[\App\Http\Controllers\Hotel\RoomController::class,'addFacilities']);


Route::prefix('bookings')->group(function(){
    Route::get('/',[BookingController::class,'index']);
});
Route::resource('bookings',BookingController::class);
Route::get('/search',[BookingController::class,'searchHotels'])->middleware('auth:sanctum');
