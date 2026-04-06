<?php

namespace App\Http\Controllers;

use App\roomType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return RoomType::all(); // Changed from roomType to RoomType
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'breakfast_charge' => 'required|numeric|min:0',
            'half_board_charge' => 'required|numeric|min:0',
            'full_board_charge' => 'required|numeric|min:0',
            'none' => 'required|numeric|min:0',
        ]);

        $roomType = RoomType::create([ // Changed from roomType to RoomType
            'name' => $request->name,
            'breakfast_charge' => $request->breakfast_charge,
            'half_board_charge' => $request->half_board_charge,
            'full_board_charge' => $request->full_board_charge,
            'none' => $request-> none,
            'createdBy' => $request->createdBy, // Changed from $request->createdBy to Auth::id()
        ]);

        return response()->json($roomType, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return RoomType::findOrFail($id);
    }
















































































































































































































































































































































































































































































































    



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
        {
            $note = RoomType::findOrFail($id);
            $note->update($request->all()); 
            return $note;
        }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RoomType $roomType) // Changed from roomType to RoomType
    {
        $roomType->delete();

        return response()->json(null, 204);
    }
}
