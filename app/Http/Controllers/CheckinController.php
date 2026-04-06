<?php

namespace App\Http\Controllers;

use App\checkin;
use App\payment;
use App\room;
use App\order;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CheckinController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function index()
    {
        $allCheckin = DB::table('checkins')
            ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
            ->select('checkins.*', 'rooms.roomName as room_name', 'rooms.roomNumber') // adjust columns
            ->orderByDesc('checkins.created_at')
            ->whereNull('deleted_at')
            ->get();

        return $allCheckin;
    }

   public function checkinOnly()
    {
        $allCheckin = DB::table('checkins')
            ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
            ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id') // assuming roomType is a foreign key
            ->select('checkins.*', 
                    'rooms.roomName as room_name', 
                    'rooms.roomNumber',
                    'room_types.name as room_type_name') // adjust column names as needed
            ->orderByDesc('checkins.created_at')
            ->where('checkins.checkedOut', 'No')
            ->whereNull('deleted_at')
            ->get();

        return $allCheckin;
    }

        // public function checkinOnly()
        // {
        //     $allCheckin = DB::table('checkins')
        //         ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
        //         ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
        //         ->select(
        //             'checkins.*',
        //             'rooms.roomName as room_name',
        //             'rooms.roomNumber',
        //             'room_types.name as room_type_name'
        //         )
        //         ->orderByDesc('checkins.created_at')
        //         ->where('checkins.checkedOut', 'No')
        //         ->whereNull('deleted_at')
        //         ->get();

        //     // Broadcast the data in real time
        //     broadcast(new CheckinUpdated($allCheckin));

        //     // Still return data (optional)
        //     return response()->json($allCheckin);
        // }

//    public function checkinPaymentList()
//     {
//         $allCheckin = DB::table('checkins')
//             ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
//             ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id') // assuming roomType is a foreign key
//             ->select('checkins.*', 
//                     'rooms.roomName as room_name', 
//                     'rooms.roomNumber',
//                     'room_types.name as room_type_name') // adjust column names as needed
//             ->orderByDesc('checkins.created_at')
//             ->where('checkins.checkedOut', 'No')
//             ->where('checkins.paid', 0)
//             ->where('checkins.undertaking', 0)
//             ->whereNull('deleted_at')
//             ->get();

//         return $allCheckin;
//     }

    public function checkinPaymentList()
    {
        $allCheckin = DB::table('checkins')
            ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
            ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->select('checkins.*', 
                    'rooms.roomName as room_name', 
                    'rooms.roomNumber',
                    'room_types.name as room_type_name',
                    'room_types.none',
                    'room_types.breakfast_charge',
                    'room_types.half_board_charge',
                    'room_types.full_board_charge')
            ->orderByDesc('checkins.created_at')
            ->where('checkins.checkedOut', 'No')
            ->where('checkins.paid', 0)
            ->where('checkins.undertaking', 0)
            ->whereNull('deleted_at')
            ->get();

        // Load additional data for each check-in
        $allCheckin->transform(function ($checkin) {
            // Load payments
            $payments = DB::table('payments')
                ->where('checkin_id', $checkin->id)
                ->get();
            $checkin->payments = $payments;

            // Load orders with order details
            $orders = DB::table('orders')
                ->where('checkin_id', $checkin->id)
                ->get();

            // Load order details for each order
            $orders->transform(function ($order) {
                $orderDetails = DB::table('order_details')
                    ->where('order_id', $order->id)
                    ->get();
                $order->order_detail = $orderDetails;
                return $order;
            });

            $checkin->orders = $orders;

            // Load deposits and applications
            $depositPayments = DB::table('deposit_payments')
                ->where('checkin_id', $checkin->id)
                ->get();

            if ($depositPayments->count() > 0) {
                $allApplications = collect();
                $summary = [
                    'total_deposit' => 0,
                    'room' => 0,
                    'order' => 0
                ];

                foreach ($depositPayments as $depositPayment) {
                    // Fetch applications for this deposit
                    $depositApplications = DB::table('deposit_applications')
                        ->where('deposit_payment_id', $depositPayment->id)
                        ->get();

                    // Add to master collection
                    $allApplications = $allApplications->merge($depositApplications);

                    // Update total deposit
                    $summary['total_deposit'] += (float) $depositPayment->total_amount;

                    // Update applied amounts
                    foreach ($depositApplications as $application) {
                        $appliedTo = strtolower($application->applied_to);

                        if ($appliedTo === 'room') {
                            $summary['room'] += (float) $application->amount_applied;
                        } elseif ($appliedTo === 'order') {
                            $summary['order'] += (float) $application->amount_applied;
                        }
                    }
                }

                // Attach to checkin
                $checkin->deposit_applications = $allApplications;
                $checkin->deposit_summary = $summary;
            } else {
                $checkin->deposit_applications = collect();
                $checkin->deposit_summary = [
                    'total_deposit' => 0,
                    'room' => 0,
                    'order' => 0
                ];
            }

            // Add room info (already included in the main query)
            $checkin->room = (object) [
                'none' => $checkin->none,
                'breakfast_charge' => $checkin->breakfast_charge,
                'half_board_charge' => $checkin->half_board_charge,
                'full_board_charge' => $checkin->full_board_charge
            ];

            return $checkin;
        });

        return $allCheckin;
    }

    public function checkinUndertakingtList()
    {
        $allCheckin = DB::table('checkins')
            ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
            ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->select('checkins.*', 
                    'rooms.roomName as room_name', 
                    'rooms.roomNumber',
                    'room_types.name as room_type_name',
                    'room_types.none',
                    'room_types.breakfast_charge',
                    'room_types.half_board_charge',
                    'room_types.full_board_charge')
            ->orderByDesc('checkins.created_at')
            ->where('checkins.checkedOut', 'Yes')
            ->where('checkins.undertaking', 1)
            ->where('checkins.paid', 0)
            ->whereNull('deleted_at')
            ->get();

        // Load additional data for each check-in
        $allCheckin->transform(function ($checkin) {
            // Load payments
            $payments = DB::table('payments')
                ->where('checkin_id', $checkin->id)
                ->get();
            $checkin->payments = $payments;

            // Load orders with order details
            $orders = DB::table('orders')
                ->where('checkin_id', $checkin->id)
                ->get();

            // Load order details for each order
            $orders->transform(function ($order) {
                $orderDetails = DB::table('order_details')
                    ->where('order_id', $order->id)
                    ->get();
                $order->order_detail = $orderDetails;
                return $order;
            });

            $checkin->orders = $orders;

            // Load deposits and applications
            $depositPayments = DB::table('deposit_payments')
                ->where('checkin_id', $checkin->id)
                ->get();

            if ($depositPayments->count() > 0) {
                $allApplications = collect();
                $summary = [
                    'total_deposit' => 0,
                    'room' => 0,
                    'order' => 0
                ];

                foreach ($depositPayments as $depositPayment) {
                    // Fetch applications for this deposit
                    $depositApplications = DB::table('deposit_applications')
                        ->where('deposit_payment_id', $depositPayment->id)
                        ->get();

                    // Add to master collection
                    $allApplications = $allApplications->merge($depositApplications);

                    // Update total deposit
                    $summary['total_deposit'] += (float) $depositPayment->total_amount;

                    // Update applied amounts
                    foreach ($depositApplications as $application) {
                        $appliedTo = strtolower($application->applied_to);

                        if ($appliedTo === 'room') {
                            $summary['room'] += (float) $application->amount_applied;
                        } elseif ($appliedTo === 'order') {
                            $summary['order'] += (float) $application->amount_applied;
                        }
                    }
                }

                // Attach to checkin
                $checkin->deposit_applications = $allApplications;
                $checkin->deposit_summary = $summary;
            } else {
                $checkin->deposit_applications = collect();
                $checkin->deposit_summary = [
                    'total_deposit' => 0,
                    'room' => 0,
                    'order' => 0
                ];
            }

            // Add room info (already included in the main query)
            $checkin->room = (object) [
                'none' => $checkin->none,
                'breakfast_charge' => $checkin->breakfast_charge,
                'half_board_charge' => $checkin->half_board_charge,
                'full_board_charge' => $checkin->full_board_charge
            ];

            return $checkin;
        });

        return $allCheckin;
    }

    public function pendingCheckoutList()
    {
        $now = Carbon::now();
        $today = Carbon::today();
        $triggerTime = Carbon::today()->setTime(11, 30);

        if ($now->greaterThanOrEqualTo($triggerTime)) {
            // First get pending checkouts with room information
            $pendingCheckouts = DB::table('checkins')
                ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
                ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
                ->select(
                    'checkins.*',
                    'rooms.roomName as room_name',
                    'rooms.roomNumber',
                    'room_types.name as room_type_name'
                )
                ->where('checkedOut', 'No')
                ->where(function ($query) use ($today) {
                    $query->where(function ($q) use ($today) {
                        $q->where('extend', 'Yes')
                        ->whereDate('new_departure_date', $today);
                    })->orWhere(function ($q) use ($today) {
                        $q->where(function ($q2) {
                            $q2->whereNull('extend')->orWhere('extend', 'No');
                        })
                        ->whereDate('departure_date', $today);
                    });
                })
                ->orderBy('checkins.name')
                ->get();

            // Get payment totals for these checkins
            $checkinIds = $pendingCheckouts->pluck('id');
            $paymentTotals = DB::table('payments')
                ->select(
                    'checkin_id',
                    DB::raw('COALESCE(SUM(amount_paid), 0) as amount_paid')
                )
                ->whereIn('checkin_id', $checkinIds)
                ->groupBy('checkin_id')
                 ->whereNull('deleted_at')
                ->get()
                ->keyBy('checkin_id');

            // Merge payment data with checkouts
            $pendingCheckouts = $pendingCheckouts->map(function ($checkin) use ($paymentTotals) {
                $checkin->amount_paid = $paymentTotals[$checkin->id]->amount_paid ?? 0;
                return $checkin;
            });

            return response()->json(['pending_checkouts' => $pendingCheckouts]);
        }

        return response()->json(['pending_checkouts' => []]);
    }

    public function checkinStartWithFilter($parameter)
    {
        $filter = checkin::select()
        ->where('name', 'like', $parameter.'%')
        ->orderBy('id')
        ->get();
        return $filter;
    }


    public function checkinCount()
    {
        $today = Carbon::today();

        $count = DB::table('checkins')
            ->where('checkedOut', 'No')
            ->whereNull('deleted_at')
            ->count();

        return response()->json(['daily_checkin_count' => $count]);
    }

    public function pendingCheckoutCount()
    {
        $now = Carbon::now();
        $today = Carbon::today();
        $triggerTime = Carbon::today()->setTime(11, 00); // Change to 11:00 if needed

        // Proceed only if current time is >= 11:00 AM
        if ($now->greaterThanOrEqualTo($triggerTime)) {
            $count = DB::table('checkins')
                ->where('checkedOut', 'No')
                ->whereNull('deleted_at')
                ->where(function ($query) use ($today) {
                    $query->where(function ($q) use ($today) {
                        $q->where('extend', 'Yes')
                        ->whereDate('new_departure_date', $today);
                    })->orWhere(function ($q) use ($today) {
                        $q->where(function ($q2) {
                            $q2->whereNull('extend')->orWhere('extend', 'No');
                        })
                        ->whereDate('departure_date', $today);
                    });
                })
                ->count();

            return response()->json(['pending_checkout_count' => $count]);
        }

        // Always return something, even if count is not ready yet
        return response()->json(['pending_checkout_count' => 0]);
    }

    public function pendingCheckoutNotificationList()
    {
        $now = Carbon::now();
        $today = Carbon::today();
        $triggerTime = Carbon::today()->setTime(11, 00); // Change to 11:00 if needed

        // Proceed only if current time is >= 11:00 AM
        if ($now->greaterThanOrEqualTo($triggerTime)) {
            $pendingCheckouts = DB::table('checkins')
                ->where('checkedOut', 'No')
                ->whereNull('deleted_at')
                ->where(function ($query) use ($today) {
                    $query->where(function ($q) use ($today) {
                        $q->where('extend', 'Yes')
                        ->whereDate('new_departure_date', $today);
                    })->orWhere(function ($q) use ($today) {
                        $q->where(function ($q2) {
                            $q2->whereNull('extend')->orWhere('extend', 'No');
                        })
                        ->whereDate('departure_date', $today);
                    });
                })
                ->get();

            return response()->json(['pending_checkouts' => $pendingCheckouts]);
        }

        // Always return something, even if not ready yet
        return response()->json(['pending_checkouts' => []]);
    }


    public function checkinOut()
    {
        $allCheckin = DB::table('checkins')
            ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
            ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->leftJoin('payments', function($join) {
                $join->on('checkins.id', '=', 'payments.checkin_id');
            })
            ->select(
                'checkins.id',
                'checkins.name',
                'checkins.gender',
                'checkins.contact',
                'checkins.duration',
                'checkins.arrival_date',
                'checkins.departure_date',
                'checkins.new_departure_date',
                'checkins.meal',
                'checkins.paid',
                'checkins.checkedOut',
                'checkins.extend',
                'checkins.extended_days',
                'rooms.roomName as room_name', 
                'rooms.roomNumber',
                'room_types.name as room_type_name',
                DB::raw('COALESCE(SUM(payments.amount_paid), 0) as amount_paid')
            )
            ->groupBy([
                'checkins.id',
                'checkins.name',
                'checkins.gender',
                'checkins.contact',
                'checkins.duration',
                'checkins.arrival_date',
                'checkins.departure_date',
                'checkins.new_departure_date',
                'checkins.meal',
                'checkins.paid',
                'checkins.checkedOut',
                'checkins.extend',
                'checkins.extended_days',
                'rooms.roomName',
                'rooms.roomNumber',
                'room_types.name'
            ])
            ->orderByDesc('checkins.created_at')
            ->where('checkins.checkedOut', 'Yes')
            ->get();

        return $allCheckin;
    }

    public function checkinListByDateRanget(Request $request)
    {
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');

        $query = DB::table('checkins')
            ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
            ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->leftJoin('payments', function($join) {
                $join->on('checkins.id', '=', 'payments.checkin_id');
            })
            ->select(
                'checkins.id',
                'checkins.name',
                'checkins.gender',
                'checkins.contact',
                'checkins.duration',
                'checkins.arrival_date',
                'checkins.departure_date',
                'checkins.new_departure_date',
                'checkins.meal',
                'checkins.paid',
                'checkins.checkedOut',
                'checkins.extend',
                'checkins.extended_days',
                'rooms.roomName as room_name', 
                'rooms.roomNumber',
                'room_types.name as room_type_name',
                DB::raw('COALESCE(SUM(payments.amount_paid), 0) as amount_paid')
            )
            ->groupBy([
                'checkins.id',
                'checkins.name',
                'checkins.gender',
                'checkins.contact',
                'checkins.duration',
                'checkins.arrival_date',
                'checkins.departure_date',
                'checkins.new_departure_date',
                'checkins.meal',
                'checkins.paid',
                'checkins.checkedOut',
                'checkins.extend',
                'checkins.extended_days',
                'rooms.roomName',
                'rooms.roomNumber',
                'room_types.name'
            ])
            ->where('checkins.checkedOut', 'No')
            ->orderByDesc('checkins.created_at');

        // 🔍 Filter by COALESCE(new_departure_date, departure_date)
        if ($startDate && $endDate) {
            // $query->whereBetween(DB::raw('COALESCE(checkins.arrival_date)'), [$startDate, $endDate]);
            $query->whereBetween('checkins.created_at', [$startDate, $endDate]);
        }

        return $query->get();
    }


    public function checkinOuListByDateRanget(Request $request)
    {
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');

        $query = DB::table('checkins')
            ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
            ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->leftJoin('payments', function($join) {
                $join->on('checkins.id', '=', 'payments.checkin_id');
            })
            ->select(
                'checkins.id',
                'checkins.name',
                'checkins.gender',
                'checkins.contact',
                'checkins.duration',
                'checkins.arrival_date',
                'checkins.departure_date',
                'checkins.new_departure_date',
                'checkins.actual_checkout_date',
                'checkins.meal',
                'checkins.paid',
                'checkins.checkedOut',
                'checkins.extend',
                'checkins.extended_days',
                'rooms.roomName as room_name', 
                'rooms.roomNumber',
                'room_types.name as room_type_name',
                DB::raw('COALESCE(SUM(payments.amount_paid), 0) as amount_paid')
            )
            ->groupBy([
                'checkins.id',
                'checkins.name',
                'checkins.gender',
                'checkins.contact',
                'checkins.duration',
                'checkins.arrival_date',
                'checkins.departure_date',
                'checkins.new_departure_date',
                'checkins.actual_checkout_date',
                'checkins.meal',
                'checkins.paid',
                'checkins.checkedOut',
                'checkins.extend',
                'checkins.extended_days',
                'rooms.roomName',
                'rooms.roomNumber',
                'room_types.name'
            ])
            ->where('checkins.checkedOut', 'Yes')
            ->orderByDesc('checkins.created_at');

        // 🔍 Filter by COALESCE(new_departure_date, departure_date)
        if ($startDate && $endDate) {
            $query->whereBetween(DB::raw('COALESCE(checkins.actual_checkout_date)'), [$startDate, $endDate]);
        }

        return $query->get();
    }

    public function undertakingListByDateRanget(Request $request)
    {
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');

        $query = DB::table('checkins')
            ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
            ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->leftJoin('payments', function($join) {
                $join->on('checkins.id', '=', 'payments.checkin_id');
            })
            ->select(
                'checkins.id',
                'checkins.name',
                'checkins.gender',
                'checkins.contact',
                'checkins.duration',
                'checkins.arrival_date',
                'checkins.departure_date',
                'checkins.new_departure_date',
                'checkins.actual_checkout_date',
                'checkins.meal',
                'checkins.paid',
                'checkins.checkedOut',
                'checkins.extend',
                'checkins.extended_days',
                'rooms.roomName as room_name', 
                'rooms.roomNumber',
                'room_types.name as room_type_name',
                DB::raw('COALESCE(SUM(payments.amount_paid), 0) as amount_paid')
            )
            ->groupBy([
                'checkins.id',
                'checkins.name',
                'checkins.gender',
                'checkins.contact',
                'checkins.duration',
                'checkins.arrival_date',
                'checkins.departure_date',
                'checkins.new_departure_date',
                'checkins.actual_checkout_date',
                'checkins.meal',
                'checkins.paid',
                'checkins.checkedOut',
                'checkins.extend',
                'checkins.extended_days',
                'rooms.roomName',
                'rooms.roomNumber',
                'room_types.name'
            ])
            ->where('checkins.checkedOut', 'Yes')
            ->where('checkins.undertaking', 1)
            ->orderByDesc('checkins.created_at');

        // 🔍 Filter by COALESCE(new_departure_date, departure_date)
        if ($startDate && $endDate) {
            $query->whereBetween(DB::raw('COALESCE(checkins.actual_checkout_date)'), [$startDate, $endDate]);
        }

        return $query->get();
    }


    public function dailyCheckoutCount()
    {
        $today = Carbon::today();

        $count = DB::table('checkins')
            ->where('checkedOut', 'Yes')
            ->whereDate('actual_checkout_date', $today) // Use checkout_date if available
            ->count();

        return response()->json(['daily_checkout_count' => $count]);
    }


    public function dailyCheckinOut()
    {
        $today = Carbon::today();

        $allCheckin = DB::table('checkins')
            ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
            ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->select(
                'checkins.*', 
                'rooms.roomName as room_name', 
                'rooms.roomNumber',
                'room_types.name as room_type_name'
            )
            ->where('checkins.checkedOut', 'Yes')
            ->whereDate('checkins.updated_at', $today) // assuming this is when checkout status is updated
            ->orderByDesc('checkins.updated_at')
            ->get();

        return $allCheckin;
    }

    public function checkinOutByDateRange(Request $request)
    {
        $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
        $endDate = Carbon::parse($request->input('end_date'))->endOfDay();

        $checkouts = DB::table('checkins')
            ->join('rooms', 'checkins.room_id', '=', 'rooms.id')
            ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->select(
                'checkins.*',
                'rooms.roomName as room_name',
                'rooms.roomNumber',
                'room_types.name as room_type_name'
            )
            ->where('checkins.checkedOut', 'Yes')
            ->whereBetween('checkins.updated_at', [$startDate, $endDate]) // Filter by date range
            ->orderByDesc('checkins.updated_at')
            ->get();

        return response()->json($checkouts);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */


    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|min:2',
    //         'gender' => 'required',
    //         'arrival_date' => 'required|date',
    //         'departure_date' => 'required|date|after:arrival_date',
    //         'duration' => 'required|numeric|min:1',
    //         'room_id' => 'required|exists:rooms,id',
    //         'total_bill' => 'required|numeric|min:0',
    //         'amount_paid' => 'required|numeric|min:0',
    //         'outstanding_balance' => 'required|numeric',
    //         'contact' => 'nullable|string',
    //         'meal' => 'nullable|string',
    //         'hasMealPlan' => 'boolean',
    //         'createdBy' => 'nullable',
    //         'service_places_id' => 'required_if:paid,true|integer|exists:service_places,id',
    //         'paymentStatus' => 'required|string',
    //         'paid' => 'required|boolean'
    //     ]);

    //     DB::beginTransaction();

    //     try {
    //         $userId = Auth::id();

    //         // Create checkin record
    //         $checkin = Checkin::create([
    //             'name' => $validated['name'],
    //             'room_id' => $validated['room_id'],
    //             'gender' => $validated['gender'],
    //             'contact' => $validated['contact'] ?? null,
    //             'arrival_date' => $validated['arrival_date'],
    //             'departure_date' => $validated['departure_date'],
    //             'duration' => $validated['duration'],
    //             'meal' => $validated['meal'] ?? null,
    //             'hasMealPlan' => $validated['hasMealPlan'] ?? false,
    //             'paid' => $validated['paid'],
    //             'paymentStatus' => $validated['paymentStatus'],
    //             'user_id' => $userId,
    //             'extend' => 'No',
    //             'group_identifier' => Str::uuid(),
    //         ]);

    //         // Mark room as occupied
    //         $room = Room::find($validated['room_id']);
    //         if (!$room) {
    //             throw new Exception('Selected room not found');
    //         }

    //         $room->update([
    //             'condition' => 'occupied',
    //             'checkin_id' => $checkin->id,
    //         ]);

    //         // Create payment record if paid
    //         if ($validated['paid']) {
    //             $reference = 'PAY-' . now()->format('Ymd') . '-' . $checkin->id;

    //             Payment::create([
    //                 'reference' => $reference,
    //                 'checkin_id' => $checkin->id,
    //                 'total_bill' => $validated['total_bill'],
    //                 'amount_paid' => $validated['amount_paid'],
    //                 'outstanding_balance' => $validated['outstanding_balance'],
    //                 'payment_amount' => 0, // For initial payment, previous balance is always 0
    //                 'duration' => $validated['duration'],
    //                 'user_id' => $userId,
    //                 'date' => now(),
    //                 'createdBy' => $validated['createdBy'],
    //                 'service_places_id' => $validated['service_places_id'],
    //                 'type' => 'initial',
    //             ]);
    //         }

    //         DB::commit();

    //         return response()->json([
    //             'message' => 'Checkin created successfully',
    //             'data' => $checkin->load('payments'),
    //             'group_identifier' => $checkin->group_identifier
    //         ], 201);

    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'message' => 'Error creating checkin: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:2',
            'gender' => 'required',
            'arrival_date' => 'required|date',
            'departure_date' => 'required|date|after:arrival_date',
            'duration' => 'required|numeric|min:1',
            'room_id' => 'required|exists:rooms,id',
            'total_bill' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'room_amount' => 'required|numeric|min:0',
            'order_amount' => 'required|numeric|min:0',
            'outstanding_balance' => 'required|numeric',
            'contact' => 'nullable|string',
            'payment_method' => 'string',
            'payment_for' => 'string',
            'meal' => 'nullable|string',
            'hasMealPlan' => 'boolean',
            'createdBy' => 'nullable',
            'service_places_id' => 'required_if:paid,true|integer|exists:service_places,id',
            'paymentStatus' => 'required|string',
            'paid' => 'required|boolean'
        ]);

        DB::beginTransaction();

        try {
            $userId = Auth::id();

            // Create checkin record
            $checkin = Checkin::create([
                'name' => $validated['name'],
                'room_id' => $validated['room_id'],
                'gender' => $validated['gender'],
                'contact' => $validated['contact'] ?? null,
                'arrival_date' => $validated['arrival_date'],
                'departure_date' => $validated['departure_date'],
                'duration' => $validated['duration'],
                'meal' => $validated['meal'] ?? null,
                'hasMealPlan' => $validated['hasMealPlan'] ?? false,
                'paid' => $validated['paid'],
                'paymentStatus' => $validated['paymentStatus'],
                'user_id' => $userId,
                'extend' => 'No',
                'group_identifier' => Str::uuid(),
            ]);

            // Mark room as occupied
            $room = Room::find($validated['room_id']);
            if (!$room) {
                throw new Exception('Selected room not found');
            }

            $room->update([
                'condition' => 'occupied',
                'checkin_id' => $checkin->id,
            ]);

            // Create payment record if paid
            if ($validated['paid']) {
                // Count existing payments (should be 0 at this point)
                $paymentCount = Payment::where('checkin_id', $checkin->id)->count() + 1;

                // Create formatted reference
                $formattedReference = 'PAY-RM-' . now()->format('Ymd') . $checkin->id . '-' . $paymentCount;

                Payment::create([
                    'reference' => $formattedReference,
                    'checkin_id' => $checkin->id,
                    'total_bill' => $validated['total_bill'],
                    'amount_paid' => $validated['amount_paid'],
                    'outstanding_balance' => 0,
                    'payment_amount' => 0, // For initial payment, previous balance is always 0
                    'duration' => $validated['duration'],
                    'user_id' => $userId,
                    'date' => now(),
                    'type' => 'initial',
                    'previous_payment' => 0,
                    'payment_method' => $validated['payment_method'],
                    'payment_for' => 'room',
                    'room_amount' => (float) $validated['room_amount'],
                    'order_amount' => 0,
                    'comment' => $validated['comment'] ?? null,
                    'service_places_id' => $validated['service_places_id'],
                    'createdBy' => $validated['createdBy']
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Checkin created successfully',
                'data' => $checkin->load('payments'),
                'group_identifier' => $checkin->group_identifier
            ], 201);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error creating checkin: ' . $e->getMessage()
            ], 500);
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\checkin  $checkin
     * @return \Illuminate\Http\Response
     */
    // public function show($id)
    // {
    //     $checkin = Checkin::with('payments','orders')
    //         ->where('id', $id)
    //         ->first();

    //     if ($checkin) {
    //         $room = \DB::table('rooms')
    //             ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
    //             ->where('rooms.id', $checkin->room_id)
    //             ->select(
    //                 'rooms.*', 'room_types.name as room_type_name',
    //                 'room_types.none',
    //                 'room_types.breakfast_charge',
    //                 'room_types.half_board_charge',
    //                 'room_types.full_board_charge',
    //                 )
    //             ->first();

    //         $checkin->room = $room;
    //     }

    //     return $checkin;
    // }

    // public function show($id)
    // {
    //     $checkin = Checkin::with([
    //         'payments',
    //         'orders.orderDetails' // Now this will work
    //     ])
    //     ->where('id', $id)
    //     ->first();
    
    //     if ($checkin) {
    //         $room = \DB::table('rooms')
    //             ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
    //             ->where('rooms.id', $checkin->room_id)
    //             ->select(
    //                 'rooms.*', 
    //                 'room_types.name as room_type_name',
    //                 'room_types.none',
    //                 'room_types.breakfast_charge',
    //                 'room_types.half_board_charge',
    //                 'room_types.full_board_charge',
    //             )
    //             ->first();
    
    //         $checkin->room = $room;
    //     }
    
    //     return $checkin;
    // }

    public function show($id)
    {
        $checkin = Checkin::with([
                'payments',
                'depositPayment', // many deposits possible
                'orders.orderDetails'
            ])
            ->where('id', $id)
            ->first();
        
        if ($checkin) {
            // Attach room info
            $room = \DB::table('rooms')
                ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
                ->where('rooms.id', $checkin->room_id)
                ->select(
                    'rooms.*', 
                    'room_types.name as room_type_name',
                    'room_types.none',
                    'room_types.breakfast_charge',
                    'room_types.half_board_charge',
                    'room_types.full_board_charge'
                )
                ->first();

            $checkin->room = $room;

            // Handle deposits and applications
            if ($checkin->depositPayment && $checkin->depositPayment->count() > 0) {
                $allApplications = collect();
                $summary = [
                    'total_deposit' => 0,
                    'room' => 0,
                    'order' => 0
                ];

                foreach ($checkin->depositPayment as $depositPayment) {
                    // Fetch applications for this deposit
                    $depositApplications = \DB::table('deposit_applications')
                        ->where('deposit_payment_id', $depositPayment->id)
                        ->get();

                    // Add to master collection
                    $allApplications = $allApplications->merge($depositApplications);

                    // Update total deposit
                    $summary['total_deposit'] += (float) $depositPayment->total_amount;

                    // Update applied amounts
                    foreach ($depositApplications as $application) {
                        $appliedTo = strtolower($application->applied_to);

                        if ($appliedTo === 'room') {
                            $summary['room'] += (float) $application->amount_applied;
                        } elseif ($appliedTo === 'order') {
                            $summary['order'] += (float) $application->amount_applied;
                        }
                    }
                }

                // Attach to checkin
                $checkin->deposit_applications = $allApplications;
                $checkin->deposit_summary = $summary;
            }
        }

        return $checkin;
    }


/**
 * Calculate deposit application summary
 */
private function getDepositSummary($checkin)
{
    $summary = [
        'total_deposit' => 0,
        'room' => 0,
        'order' => 0
    ];

    if ($checkin->depositPayment) {
        $summary['total_deposit'] = $checkin->depositPayment->total_amount;

        // Sum amounts by application type
        if ($checkin->depositPayment->depositApplications) {
            foreach ($checkin->depositPayment->depositApplications as $application) {
                if ($application->applied_to === 'room') {
                    $summary['room'] += $application->amount_applied;
                } elseif ($application->applied_to === 'order') {
                    $summary['order'] += $application->amount_applied;
                }
            }
        }
    }

    return $summary;
}


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\checkin  $checkin
     * @return \Illuminate\Http\Response
     */
    public function edit(checkin $checkin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\checkin  $checkin
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $checkin = checkin::findOrFail($id);
        $checkin->update($request->all()); 
        return $checkin;
    }

    // public function extendStay(Request $request, $id)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'checkin_id' => 'required|exists:checkins,id',
    //         'amount_paid' => 'required|numeric|min:0',
    //         'previous_payment' => 'required|numeric|min:0',
    //         'payment_method' => 'required|string',
    //         'reference' => 'nullable|string|max:255',
    //         'comment' => 'nullable|string',
    //         'service_places_id' => 'required|exists:service_places,id',
    //         'outstanding_balance' => 'required|numeric|min:0',
    //         'total_bill' => 'required|numeric|min:0',
    //         'room_amount' => 'required|numeric|min:0',
    //         'order_amount' => 'required|numeric|min:0',
    //         'createdBy' => 'required|string',
    //         'extend' => 'nullable|string|in:Yes,No',
    //         'extended_days' => 'nullable|integer|min:0',
    //         'new_departure_date' => 'nullable|date',
    //         'new_meal_plan' => 'nullable|string',
    //         'paid' => 'nullable|boolean',
    //     ]);
        
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => $validator->errors()->first()
    //         ], 422);
    //     }
        
    //     $validated = $validator->validated(); // Now you have your validated array
        

    //     DB::beginTransaction();

    //     try {
    //         $checkin = Checkin::findOrFail($id);

    //         if ($request->paid) {
    //             if (!$request->has(['total_bill', 'amount_paid', 'outstanding_balance', 'service_places_id'])) {
    //                 throw new \Exception('Payment information required when marking as paid');
    //             }
    //         }

    //         $outstanding = $validated['outstanding_balance'];

    //         $checkin->update([
    //             'extend' => $request->extend,
    //             'extended_days' => $request->extended_days,
    //             'new_departure_date' => $request->new_departure_date,
    //             'new_meal_plan' => $request->new_meal_plan,
    //             'comments' => $request->comments ?? null,
    //             'paid' => ($outstanding == 0 && $request->paid) ? 1 : 0, // ✅ updated logic
    //         ]);
            

    //         if ($request->paid) {
    //             // Count previous payments to generate unique reference
    //             $paymentCount = Payment::where('checkin_id', $checkin->id)->count() + 1;

    //             $payment = Payment::create([
    //                 'checkin_id' => $checkin->id,
    //                 'total_bill' => $request->total_bill,
    //                 'amount_paid' => $request->amount_paid,
    //                 'outstanding_balance' => $request->outstanding_balance,
    //                 'payment_method' => $request->payment_method,
    //                 'previous_payment' => $request->previous_payment ?? 0,
    //                 'duration' => $request->extended_days,
    //                 'user_id' => auth()->id(),
    //                 'service_places_id' => $request->service_places_id,
    //                 'date' => now(),
    //                 'createdBy' => $request->createdBy ?? auth()->user()->name,
    //                 'type' => 'extension',
    //             ]);

    //             $formattedReference = 'PAY-' . now()->format('Ymd') . $checkin->id . '-' . $paymentCount;

    //             $payment->update([
    //                 'reference' => $request->reference ?? $formattedReference
    //             ]);
    //         }
    

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Stay extended successfully',
    //             'data' => $checkin
    //         ]);

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage()
    //         ], 400);
    //     }
    // }

    public function extendStay(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'checkin_id'         => 'required|exists:checkins,id',
            'amount_paid'        => 'required|numeric|min:0',
            'previous_payment'   => 'required|numeric|min:0',
            'payment_method'     => 'required|string',
            'reference'          => 'nullable|string|max:255',
            'comment'            => 'nullable|string',
            'service_places_id'  => 'required|exists:service_places,id',
            'outstanding_balance'=> 'required|numeric|min:0',
            'total_bill'         => 'required|numeric|min:0',
            'room_amount'        => 'required|numeric|min:0',
            'order_amount'       => 'required|numeric|min:0',
            'createdBy'          => 'required|string',
            'extend'             => 'nullable|string|in:Yes,No',
            'extended_days'      => 'nullable|integer|min:0',
            'new_departure_date' => 'nullable|date',
            'new_meal_plan'      => 'nullable|string',
            'payment_for'        => 'nullable|string',
            'paid'               => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $data = $validator->validated();

        DB::beginTransaction();

        try {
            $checkin = Checkin::findOrFail($id);

            // Update checkin details
            $updateData = [
                'extend'            => $data['extend'] ?? 'Yes',
                'new_departure_date'=> $data['new_departure_date'] ?? null,
                'new_meal_plan'     => $data['new_meal_plan'] ?? null,
                'comments'          => $data['comment'] ?? null,
                'paid'              => ($data['outstanding_balance'] == 0 && !empty($data['paid'])) ? 1 : 0,
            ];

            // Handle extended_days (DB driven)
            if (!empty($data['extended_days'])) {
                if ($checkin->extended_days > 0) {
                    $checkin->increment('extended_days', $data['extended_days']);
                } else {
                    $updateData['extended_days'] = $data['extended_days'];
                }
            }

            $checkin->update($updateData);
            $checkin->refresh();

            // Save payment if marked as paid
            if (!empty($data['paid'])) {
                $paymentCount = Payment::where('checkin_id', $checkin->id)->count() + 1;

                    $payment = Payment::create([
                    'checkin_id'         => $checkin->id,
                    'total_bill'         => $data['total_bill'],
                    'amount_paid'        => $data['amount_paid'],
                    'outstanding_balance'=> $data['outstanding_balance'],
                    'payment_method'     => $data['payment_method'],
                    'previous_payment'   => $data['previous_payment'] ?? 0,
                    'payment_for'        => $data['payment_for'],
                    'duration'           => $data['extended_days'] ?? 0,
                    'room_amount'        => $data['room_amount'] ?? 0,   // 👈 Added
                    'order_amount'       => $data['order_amount'] ?? 0, // 👈 Added (if required by DB)
                    'user_id'            => auth()->id(),
                    'service_places_id'  => $data['service_places_id'],
                    'date'               => now(),
                    'createdBy'          => $data['createdBy'] ?? auth()->user()->name,
                    'type'               => 'extension',
                    'reference'          => $data['reference'] 
                                            ?? 'PAY-RM-' . now()->format('Ymd') . $checkin->id . '-' . $paymentCount,
                ]);

            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Stay extended successfully',
                'data'    => $checkin
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    // public function checkout($id)
    // {
    //     DB::beginTransaction();

    //     try {
    //         $checkin = Checkin::with('room')->findOrFail($id);
            
    //         // Get undertaking status from request
    //         $undertaking = request()->input('undertaking', false);

    //         // Update checkin status
    //         $checkin->update([
    //             'checkedOut' => 'Yes',
    //             'actual_checkout_date' => now(),
    //             'comment' => request()->input('comment', null),
    //             'undertaking' => $undertaking ? 1 : 0
    //         ]);

    //         // Free the room
    //         optional($checkin->room)->update([
    //             'condition' => 'free',
    //             'checkin_id' => null
    //         ]);

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'data' => $checkin->fresh(['room']),
    //             'message' => 'Checkout completed successfully'
    //         ]);

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Checkout failed: '.$e->getMessage()
    //         ], 500);
    //     }
    // }

    public function checkout($id)
    {
        DB::beginTransaction();

        try {
            $checkin = Checkin::with('room')->findOrFail($id);
            
            // Direct assignment with ternary to ensure 1 or 0
            $undertaking = request()->input('undertaking') ? 1 : 0;

            // Update checkin status
            $checkin->update([
                'checkedOut' => 'Yes',
                'actual_checkout_date' => now(),
                'comment' => request()->input('comment', null),
                'undertaking' => $undertaking
            ]);

            // Free the room
            optional($checkin->room)->update([
                'condition' => 'free',
                'checkin_id' => null
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $checkin->fresh(['room']),
                'message' => 'Checkout completed successfully',
                'undertaking_accepted' => $undertaking
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Checkout failed: '.$e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\checkin  $checkin
     * @return \Illuminate\Http\Response
     */

    // public function delete(Request $request, $id) {
    //     try {
    //         $checkin = Checkin::with('room')->findOrFail($id);
            
    //         // Additional validation if needed
    //         if ($checkin->status === 'checked_out') {
    //             return response()->json([
    //                 'message' => 'Cannot delete already checked-out record',
    //                 'error' => 'This check-in has already been processed'
    //             ], 422);
    //         }
            
    //         DB::transaction(function () use ($checkin) {
    //             $roomId = $checkin->room_id;
    //             $checkin->delete();
                
    //             Room::where('id', $roomId)->update([
    //                 'condition' => 'free',
    //                 'checkin_id' => null
    //             ]);
    //         });
            
    //         return response()->noContent(204);
            
    //     } catch (ModelNotFoundException $e) {
    //         return response()->json([
    //             'message' => 'Check-in record not found',
    //             'error' => 'The specified check-in does not exist'
    //         ], 404);
    //     }
    // }

    public function delete(Request $request, $id) {
    try {
        $checkin = Checkin::with('room')->findOrFail($id);
        
        // Prevent deleting already checked-out records
        if ($checkin->status === 'checked_out') {
            return response()->json([
                'message' => 'Cannot delete already checked-out record',
                'error' => 'This check-in has already been processed'
            ], 422);
        }
        
        DB::transaction(function () use ($checkin) {
            $roomId = $checkin->room_id;

            // Soft delete related payments
            \DB::table('payments')
                ->where('checkin_id', $checkin->id)
                ->update(['deleted_at' => now()]);

            // Soft delete check-in itself
            $checkin->delete();
            
            // Free the room
            Room::where('id', $roomId)->update([
                'condition' => 'free',
                'checkin_id' => null
            ]);
        });
        
        return response()->noContent(204);
        
    } catch (ModelNotFoundException $e) {
        return response()->json([
            'message' => 'Check-in record not found',
            'error' => 'The specified check-in does not exist'
        ], 404);
    }
}


}
