<?php

namespace App\Http\Controllers;

use App\room;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class RoomController extends Controller
{
    public function index()
    {
        return Room::leftJoin('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            // ->orderBy('rooms.roomName')
            ->where('rooms.status', '=', 'active')
            ->get([
                'rooms.*',
                'room_types.name as category',
                'room_types.breakfast_charge',
                'room_types.half_board_charge',
                'room_types.full_board_charge',
                'room_types.none'
            ]);
    }

    public function activeRooms()
    {
        return Room::leftJoin('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->where('rooms.status', '=', 'active')
            ->get([
                'rooms.*',
                'room_types.name as category',
                'room_types.breakfast_charge',
                'room_types.half_board_charge',
                'room_types.full_board_charge',
                'room_types.none'
            ]);
    }

    public function freeRoom()
    {
        return Room::leftJoin('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->where('rooms.condition', '=', 'free')
            ->where('rooms.status', '=', 'active')
            // ->orderBy('rooms.roomName')
            ->get([
                'rooms.*',
                'room_types.name as category',
                'room_types.breakfast_charge',
                'room_types.half_board_charge',
                'room_types.full_board_charge',
                'room_types.none'
            ]);
    }

    public function freeRoomCount()
    {
        $today = Carbon::today();

        $count = DB::table('rooms')
            ->where('status', '=', 'active')
            ->where('condition', 'free')
            ->count();

        return response()->json(['free_room_count' => $count]);
    }

    
    public function generate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rooms' => 'required|array',
            'rooms.*.roomName' => 'required|string',
            'rooms.*.roomNumber' => 'required|string|unique:rooms,roomNumber',
            'rooms.*.room_type_id' => 'required',
            'rooms.*.status' => 'required|in:active,inactive',
            'rooms.*.condition' => 'required|in:free,occupied,reserved',
            'rooms.*.createdBy' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $rooms = [];
        foreach ($request->rooms as $roomData) {
            $rooms[] = Room::create($roomData);
        }

        return response()->json($rooms, 201);
    }

    public function update(Request $request, Room $room)
    {
        $validator = Validator::make($request->all(), [
            'roomName' => 'sometimes|required|string',
            'roomNumber' => 'sometimes|required|string|unique:rooms,roomNumber,'.$room->id,
            'room_type_id' => 'required',
            'status' => 'sometimes|required|in:active,inactive',
            'condition' => 'sometimes|required|in:free,occupied',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $room->update($request->all());
        return response()->json($room);
    }

    public function submit(Request $request)
    {
        // Implement any submission logic here
        return response()->json(['message' => 'Rooms submitted successfully']);
    }

    // public function show($id)
    // {
    //     return Room::where('rooms.id', $id)
    //         ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
    //         ->leftJoin('checkins', 'rooms.checkin_id', '=', 'checkins.id')
    //         ->leftJoin('payments', 'checkins.id', '=', 'payments.checkin_id')
    //         ->select(
    //             'rooms.*',
    //             'room_types.*',
    //             'checkins.*',
    //             'payments.total_bill',
    //             'payments.amount_paid',
    //             'payments.outstanding_balance',
    //             'payments.type',
    //             'payments.date'
    //             // Add other payment fields you need
    //         )
    //         ->first();
    // }

    public function show($id)
    {
        return Room::with([
            'roomType',
            'checkin' => function ($q) {
                $q->where('checkedOut', 'No');
            },
            'checkin.payments'
        ])->find($id);
    }

        
}
