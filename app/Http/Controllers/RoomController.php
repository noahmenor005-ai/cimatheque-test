<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomRequest;
use App\Models\Room;

class RoomController extends Controller
{
    public function index()
    {
        return view('rooms.index', ['rooms' => Room::latest()->paginate(15)]);
    }

    public function create()
    {
        return view('rooms.form', ['room' => new Room()]);
    }

    public function store(RoomRequest $request)
    {
        Room::create($request->validated());

        return redirect()->route('rooms.index')->with('status', 'Salle ajoutée.');
    }

    public function edit(Room $room)
    {
        return view('rooms.form', compact('room'));
    }

    public function update(RoomRequest $request, Room $room)
    {
        $room->update($request->validated());

        return redirect()->route('rooms.index')->with('status', 'Salle mise à jour.');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return back()->with('status', 'Salle supprimée.');
    }
}
