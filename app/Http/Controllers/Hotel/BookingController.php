<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hotel\BrowseRoomRequest;
use App\Http\Services\Hotel\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $bookService;
    public function __construct(BookingService $bookService)
    {
        $this->bookService = $bookService;
    }

    public function index()
    {

        $data=$this->bookService->index();
        return  $data;
    }
    public function searchHotels(BrowseRoomRequest $request){
       $data=$this->bookService->searchHotels($request);
       return $data;
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        //

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BookingRequestData $request)
    {
        //

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
