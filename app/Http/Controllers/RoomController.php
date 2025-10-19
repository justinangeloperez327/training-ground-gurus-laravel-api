<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use App\Http\Resources\RoomResource;
use App\Http\Resources\RoomCollection;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $rooms = Room::query()
            ->when($request->has('search'), function($query) use ($request) {
                $query->whereAny([
                    'room_number',
                    'name',
                    'price',
                    'type'
                ], 'like', '%'.$request->search.'%');
            })
            ->latest()
            ->paginate(10);

        // $rooms = Room::query()->latest()->get();
        // return Room::all();
        // return Room::all()->toResourceCollection();
        // return new RoomCollection($rooms);
        // return Room::query()->latest()->paginate(10)->toResourceCollection();
        // return $rooms;

        return RoomCollection::make($rooms);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoomRequest $request)
    {
        $room = Room::create($request->validated());

        return response()->json([
            'room' => RoomResource::make($room),
            'message' => 'Room Created'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room)
    {
        return RoomResource::make($room);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoomRequest $request, Room $room)
    {
        $room->update($request->validated());

        return response()->json([
            'room' => RoomResource::make($room),
            'message' => 'Room Updated'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        $room->delete();

        return response()->json([
            'message' => 'Room Deleted'
        ]);
    }
}
