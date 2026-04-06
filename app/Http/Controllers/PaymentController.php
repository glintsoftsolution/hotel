<?php

namespace App\Http\Controllers;

use App\payment;
use App\Checkin;
use App\storeUser;
use App\order;
use App\depositPayment;
use App\Models\UndertakingPayment;
use App\Models\DepositApplication;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;


class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    // Get undertaking payments for an order
public function getOrderUndertakingPayments($orderId)
{
    $undertakingPayments = UndertakingPayment::with(['user', 'originalPayment'])
        ->where('order_id', $orderId)
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        'success' => true,
        'undertaking_payments' => $undertakingPayments
    ]);
}

// Get all pending undertaking payments
public function getPendingUndertakingPayments()
{
    $pendingPayments = UndertakingPayment::with(['order', 'user'])
        ->whereIn('status', ['pending', 'partial'])
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        'success' => true,
        'pending_payments' => $pendingPayments
    ]);
}

// Add partial payment to existing undertaking
public function addPartialUndertakingPayment(Request $request, $undertakingId)
{
    $validated = $request->validate([
        'amount_paid' => 'required|numeric|min:0.01',
        'payment_method' => 'required|string',
        'notes' => 'nullable|string'
    ]);

    $undertakingPayment = UndertakingPayment::findOrFail($undertakingId);
    
    // Update amounts
    $newAmountPaid = $undertakingPayment->amount_paid + $request->amount_paid;
    $newRemainingBalance = max(0, $undertakingPayment->remaining_balance - $request->amount_paid);
    
    $isCompleted = $newRemainingBalance <= 0;

    $undertakingPayment->update([
        'amount_paid' => $newAmountPaid,
        'remaining_balance' => $newRemainingBalance,
        'payment_method' => $request->payment_method,
        'momo_number' => $request->momo_number,
        'network_provider' => $request->network_provider,
        'status' => $isCompleted ? 'completed' : 'partial',
        'notes' => $request->notes ?: $undertakingPayment->notes
    ]);

    // Create payment record for the partial payment
    $payment = Payment::create([
        'reference' => 'PARTIAL-' . uniqid(),
        'order_id' => $undertakingPayment->order_id,
        'total_bill' => $request->amount_paid,
        'amount_paid' => $request->amount_paid,
        'order_amount' => $request->amount_paid,
        'outstanding_balance' => 0,
        'duration' => 1,
        'user_id' => auth()->id(),
        'date' => now(),
        'createdBy' => $request->input('userName', auth()->user()->name),
        'service_places_id' => $undertakingPayment->service_places_id,
        'type' => 'Partial Undertaking Payment',
        'previous_payment' => $undertakingPayment->amount_paid - $request->amount_paid,
        'payment_method' => $request->payment_method,
        'payment_for' => 'order',
        'room_amount' => 0,
        'momo_number' => $request->momo_number,
        'network_provider' => $request->network_provider,
    ]);

    // Update order if completed
    if ($isCompleted) {
        $order = Order::find($undertakingPayment->order_id);
        $order->update([
            'paid' => 1,
            'undertaking' => 0,
            'PMethod' => $request->payment_method
        ]);
    }

    return response()->json([
        'success' => true,
        'message' => 'Partial payment added successfully',
        'undertaking_payment' => $undertakingPayment->fresh(),
        'payment' => $payment,
        'order' => $isCompleted ? $order->fresh() : null
    ]);
}


    public function payments(Request $request)
    {
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');
        
        $query = Payment::query()
            ->select(
                'payments.*', 
                'service_places.name as service_place_name',
                'orders.customer as order_customer_name',
                'checkins.name as checkin_name'
            )
            ->join('service_places', 'payments.service_places_id', '=', 'service_places.id')
            ->leftJoin('orders', fn($join) => $join->on('payments.order_id', '=', 'orders.id'))
            ->leftJoin('checkins', fn($join) => $join->on('payments.checkin_id', '=', 'checkins.id'));

        if ($startDate && $endDate) {
            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();

            $query->whereBetween('payments.date', [$start, $end]);
        }

        $query->orderBy('service_places.name')
            ->orderBy('payments.date');

        $payments = $query->get();

        return response()->json($payments);
    }

    public function payPendingPayment(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'cartTotal' => 'required|numeric',
            'amount_paid' => 'required|numeric',
            'PMethod' => 'required|string',
            'userName' => 'required|string',
        ]);

        // Find the order
        $order = Order::findOrFail($request->input('order_id'));
        
        // Generate invoice number if needed
        $invoiceNo = $request->input('reference') ?? 'PAY-' . uniqid();

        // Create payment record
        $payment = Payment::create([
            'reference' => $invoiceNo,
            'order_id' => $order->id,
            'total_bill' => $request->input('cartTotal'),
            'amount_paid' => $request->input('amount_paid'),
            'order_amount' => $request->input('cartTotal'),
            'outstanding_balance' => max(0, $request->input('outstanding_balance', 0)),
            'duration' => 1,
            'user_id' => $request->input('user_id', auth()->id()),
            'date' => now(),
            'createdBy' => $request->input('userName'),
            'service_places_id' => $request->input('service_places_id', 1),
            'type' => 'Order payment',
            'previous_payment' => $request->input('previous_payment', 0),
            'payment_method' => $request->input('PMethod'),
            'payment_for' => 'order',
            'room_amount' => 0,
            'momo_number' => $request->input('momoNumber'),
            'network_provider' => $request->input('networkProvider'),
        ]);

        // Update order paid status if full payment is made
        $totalPaid = $request->input('previous_payment', 0) + $request->input('amount_paid');
        $cartTotal = $request->input('cartTotal');
        
        if ($totalPaid >= $cartTotal) {
            $order->update([
                'paid' => 1,
                'PMethod' => $request->input('PMethod'),
                'momoNumber' => $request->input('momoNumber'),
                'networkProvider' => $request->input('networkProvider'),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment processed successfully',
            'payment' => $payment,
            'order' => $order->fresh() // Return updated order
        ]);
    }

    // public function payPendingUndertakingPayment(Request $request)
    // {
    //     // Validate the request
    //     $validated = $request->validate([
    //         'order_id' => 'required|exists:orders,id',
    //         'cartTotal' => 'required|numeric',
    //         'amount_paid' => 'required|numeric',
    //         'PMethod' => 'required|string',
    //         'userName' => 'required|string',
    //     ]);

    //     // Find the order
    //     $order = Order::findOrFail($request->input('order_id'));
        
    //     // Generate invoice number if needed
    //     $invoiceNo = $request->input('reference') ?? 'PAY-' . uniqid();

    //     // Create payment record
    //     $payment = Payment::create([
    //         'reference' => $invoiceNo,
    //         'order_id' => $order->id,
    //         'total_bill' => $request->input('cartTotal'),
    //         'amount_paid' => $request->input('amount_paid'),
    //         'order_amount' => $request->input('cartTotal'),
    //         'outstanding_balance' => max(0, $request->input('outstanding_balance', 0)),
    //         'duration' => 1,
    //         'user_id' => $request->input('user_id', auth()->id()),
    //         'date' => now(),
    //         'createdBy' => $request->input('userName'),
    //         'service_places_id' => $request->input('service_places_id', 1),
    //         'type' => 'Undertaking Payment', // Changed type to indicate undertaking payment
    //         'previous_payment' => $request->input('previous_payment', 0),
    //         'payment_method' => $request->input('PMethod'),
    //         'payment_for' => 'order',
    //         'room_amount' => 0,
    //         'momo_number' => $request->input('momoNumber'),
    //         'network_provider' => $request->input('networkProvider'),
    //     ]);

    //     // Calculate total paid including previous payments
    //     $totalPaid = $request->input('previous_payment', 0) + $request->input('amount_paid');
    //     $cartTotal = $request->input('cartTotal');
        
    //     // Update order status based on payment completion
    //     $updateData = [
    //         'PMethod' => $request->input('PMethod'),
    //         'momoNumber' => $request->input('momoNumber'),
    //         'networkProvider' => $request->input('networkProvider'),
    //     ];

    //     // If full payment is made, mark as paid and remove undertaking
    //     if ($totalPaid >= $cartTotal) {
    //         $updateData['paid'] = 1;
    //         $updateData['undertaking'] = 0; // Remove undertaking status
    //     } else {
    //         // If partial payment, keep undertaking status but update payment info
    //         $updateData['undertaking'] = 1; // Maintain undertaking for partial payments
    //     }

    //     $order->update($updateData);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Undertaking payment processed successfully',
    //         'payment' => $payment,
    //         'order' => $order->fresh() // Return updated order
    //     ]);
    // }

    public function payPendingUndertakingPayment(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'cartTotal' => 'required|numeric',
            'amount_paid' => 'required|numeric',
            'PMethod' => 'required|string',
            'userName' => 'required|string',
        ]);

        // Find the order
        $order = Order::findOrFail($request->input('order_id'));
        
        // Get the original payment (if any) before undertaking
        $originalPayment = Payment::where('order_id', $order->id)
            ->where('type', '!=', 'Undertaking Payment')
            ->latest()
            ->first();

        // Generate invoice number
        $invoiceNo = $request->input('reference') ?? 'UNDERTAKE-' . uniqid();

        // Create main payment record (this remains for accounting)
        $payment = Payment::create([
            'reference' => $invoiceNo,
            'order_id' => $order->id,
            'total_bill' => $request->input('cartTotal'),
            'amount_paid' => $request->input('amount_paid'),
            'order_amount' => $request->input('cartTotal'),
            'outstanding_balance' => max(0, $request->input('outstanding_balance', 0)),
            'duration' => 1,
            'user_id' => $request->input('user_id', auth()->id()),
            'date' => now(),
            'createdBy' => $request->input('userName'),
            'service_places_id' => $request->input('service_places_id', 1),
            'type' => 'Undertaking Payment',
            'previous_payment' => $request->input('previous_payment', 0),
            'payment_method' => $request->input('PMethod'),
            'payment_for' => 'order',
            'room_amount' => 0,
            'momo_number' => $request->input('momoNumber'),
            'network_provider' => $request->input('networkProvider'),
        ]);

        // Calculate amounts for undertaking payment
        $totalPaid = $request->input('previous_payment', 0) + $request->input('amount_paid');
        $cartTotal = $request->input('cartTotal');
        $amountRemaining = max(0, $cartTotal - $totalPaid);
        $isFullPayment = $totalPaid >= $cartTotal;

        // Create undertaking payment record
        $undertakingPayment = UndertakingPayment::create([
            'order_id' => $order->id,
            'original_payment_id' => $originalPayment ? $originalPayment->id : null,
            'original_amount' => $originalPayment ? $originalPayment->total_bill : $cartTotal,
            'amount_paid' => $request->input('amount_paid'),
            'amount_remaining' => $amountRemaining,
            'remaining_balance' => $amountRemaining,
            'payment_method' => $request->input('PMethod'),
            'momo_number' => $request->input('momoNumber'),
            'network_provider' => $request->input('networkProvider'),
            'transaction_token' => $request->input('transaction_token'),
            'status' => $isFullPayment ? 'completed' : ($request->input('amount_paid') > 0 ? 'partial' : 'pending'),
            'user_id' => $request->input('user_id', auth()->id()),
            'createdBy' => $request->input('userName'),
            'service_places_id' => $request->input('service_places_id', 1),
            'notes' => $request->input('notes', 'Undertaking payment recorded')
        ]);

        // Update order status
        $updateData = [
            'PMethod' => $request->input('PMethod'),
            'momoNumber' => $request->input('momoNumber'),
            'networkProvider' => $request->input('networkProvider'),
            'undertaking' => $isFullPayment ? 0 : 1, // Remove undertaking only if full payment
        ];

        if ($isFullPayment) {
            $updateData['paid'] = 1;
        }

        $order->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Undertaking payment processed successfully',
            'payment' => $payment,
            'undertaking_payment' => $undertakingPayment,
            'order' => $order->fresh()
        ]);
    }

    public function allPaymentReport(Request $request)
    {
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');
        $servicePlaceId = $request->query('service_place_id');
        
        // Regular payments query
        $regularPaymentsQuery = Payment::query()
            ->select(
                'payments.*', 
                'service_places.name as service_place_name',
                'orders.customer as order_customer_name',
                'checkins.name as checkin_name'
            )
            ->join('service_places', 'payments.service_places_id', '=', 'service_places.id')
            ->leftJoin('orders', fn($join) => $join->on('payments.order_id', '=', 'orders.id'))
            ->leftJoin('checkins', fn($join) => $join->on('payments.checkin_id', '=', 'checkins.id'));

        // Add service_place filter for regular payments
        if ($servicePlaceId) {
            $regularPaymentsQuery->where('payments.service_places_id', $servicePlaceId);
        }

        // Deposit payments query with applications using manual join
        $depositPaymentsQuery = DepositPayment::query()
            ->select([
                'deposit_payments.*',
                'checkins.name as checkin_name',
                'deposit_applications.applied_to',
                'deposit_applications.amount_applied',
                'deposit_applications.applied_at'
            ])
            ->leftJoin('checkins', 'deposit_payments.checkin_id', '=', 'checkins.id')
            ->leftJoin('deposit_applications', 'deposit_payments.id', '=', 'deposit_applications.deposit_payment_id');

        // For deposit payments, join with service_places through checkins
        if ($servicePlaceId) {
            $depositPaymentsQuery->leftJoin('service_places', 'checkins.service_places_id', '=', 'service_places.id')
                                ->where('service_places.id', $servicePlaceId);
        }

        if ($startDate && $endDate) {
            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();
            
            $regularPaymentsQuery->whereBetween('payments.date', [$start, $end]);
            $depositPaymentsQuery->whereBetween('deposit_payments.payment_date', [$start, $end]);
        }

        $regularPayments = $regularPaymentsQuery->orderBy('payments.date')->get();
        $depositPaymentsWithApplications = $depositPaymentsQuery->orderBy('deposit_payments.payment_date')->get();

        // Group deposit payments by their ID to handle multiple applications
        $groupedDepositPayments = [];
        $depositRoomTotal = 0;
        $depositOrderTotal = 0;
        $depositUnappliedTotal = 0;

        foreach ($depositPaymentsWithApplications as $item) {
            $depositId = $item->id;
            
            if (!isset($groupedDepositPayments[$depositId])) {
                $groupedDepositPayments[$depositId] = [
                    'id' => $item->id,
                    'checkin_id' => $item->checkin_id,
                    'total_amount' => $item->total_amount,
                    'payment_method' => $item->payment_method,
                    'comment' => $item->comment,
                    'reference' => $item->reference,
                    'createdBy' => $item->createdBy,
                    'user_id' => $item->user_id,
                    'payment_date' => $item->payment_date,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                    'deleted_at' => $item->deleted_at,
                    'checkin_name' => $item->checkin_name,
                    'applications' => []
                ];
            }
            
            // Only add application if it exists
            if ($item->applied_to && $item->amount_applied) {
                $groupedDepositPayments[$depositId]['applications'][] = [
                    'applied_to' => $item->applied_to,
                    'amount_applied' => $item->amount_applied,
                    'applied_at' => $item->applied_at
                ];
                
                if ($item->applied_to === 'Room') {
                    $depositRoomTotal += $item->amount_applied;
                } elseif ($item->applied_to === 'Order') {
                    $depositOrderTotal += $item->amount_applied;
                }
            }
        }

        // Calculate unapplied amounts and prepare deposit payments for response
        $depositPayments = [];
        foreach ($groupedDepositPayments as $depositId => $depositData) {
            $appliedAmount = collect($depositData['applications'])->sum('amount_applied');
            $unappliedAmount = $depositData['total_amount'] - $appliedAmount;
            $depositUnappliedTotal += $unappliedAmount;
            
            // Add applications array to the deposit payment
            $depositPayments[] = array_merge($depositData, [
                'deposit_applications' => $depositData['applications']
            ]);
        }

        $regularTotal = $regularPayments->sum('amount_paid');
        $depositTotal = array_sum(array_column($depositPayments, 'total_amount'));
        $grandTotal = $regularTotal + $depositTotal;

        return response()->json([
            'regular_payments' => $regularPayments,
            'deposit_payments' => $depositPayments,
            'summary' => [
                'regular_payments_total' => $regularTotal,
                'deposit_payments_total' => $depositTotal,
                'deposit_room_total' => $depositRoomTotal,
                'deposit_order_total' => $depositOrderTotal,
                'deposit_unapplied_total' => $depositUnappliedTotal,
                'grand_total' => $grandTotal,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'service_place_id' => $servicePlaceId
            ]
        ]);
    }

    public function countDailyPayment()
    {
        // Get the current date
        $currentDate = date('Y-m-d');
    
        // Count payments made today
        $dailyPaymentCount = Payment::whereDate('created_at', $currentDate)
        ->whereNull('deleted_at') // Exclude soft-deleted records
        ->count();
    
        return $dailyPaymentCount;
    }

    // public function cashierPaymentTotal()
    // {
    //     $totalPayment = Payment::where('user_id', Auth::id()) // Filter by authenticated user
    //         ->whereDate('created_at', now()->toDateString()) 
    //         ->whereNull('deleted_at') // Exclude soft-deleted records
    //         // Filter by today's date
    //         ->sum('amount_paid'); // Sum the deposit amounts (replace 'amount' with the actual column name)

    //     return response()->json([
    //         'totalPayment' => $totalPayment,
    //     ]);
    // }

    // public function cashierPaymentTotal()
    // {
    //     $userId = Auth::id();
    
    //     // Get the store-user mapping with store details
    //     $storeUser = StoreUser::with('store')
    //         ->where('user_id', $userId)
    //         ->first();
    
    //     if (!$storeUser) {
    //         return response()->json([
    //             'totalsByPaymentFor' => [],
    //             'grandTotal' => 0,
    //             'service_place_name' => null,
    //             'message' => 'User is not mapped to any store',
    //         ]);
    //     }
    
    //     $role = strtolower($storeUser->role);
    //     $store = $storeUser->store;
    //     $servicePlacesId = $store && isset($store->service_places_id) ? $store->service_places_id : null;
    
    //     // Grouped totals for this cashier
    //     $totalsByPaymentFor = Payment::select('payment_for', DB::raw('SUM(amount_paid) as total'))
    //         ->where('user_id', $userId)
    //         ->whereDate('created_at', now()->toDateString())
    //         ->whereNull('deleted_at')
    //         ->when($servicePlacesId, function ($query, $servicePlacesId) {
    //             return $query->where('service_places_id', $servicePlacesId);
    //         })
    //         ->groupBy('payment_for')
    //         ->pluck('total', 'payment_for');
    
    //     // Sum of all user's payment_for totals
    //     $grandTotal = $totalsByPaymentFor->sum();
    
    //     // Service place name
    //     $servicePlaceName = $servicePlacesId
    //         ? DB::table('service_places')->where('id', $servicePlacesId)->value('name')
    //         : null;
    
    //     // If admin/dev/owner → grandTotal should be sum for ALL users
    //     $privilegedRoles = ['admin', 'owner', 'developer'];
    //     if (in_array($role, $privilegedRoles)) {
    //         $totalsByPaymentFor = Payment::select('payment_for', DB::raw('SUM(amount_paid) as total'))
    //             ->whereDate('created_at', now()->toDateString())
    //             ->whereNull('deleted_at')
    //             ->groupBy('payment_for')
    //             ->pluck('total', 'payment_for');
    
    //         $grandTotal = $totalsByPaymentFor->sum();
    //     }
    
    //     return response()->json([
    //         'totalsByPaymentFor' => $totalsByPaymentFor,
    //         'grandTotal' => $grandTotal,
    //         'service_place_name' => $servicePlaceName ?? 'All Service Places',
    //     ]);
    // }
    

    public function cashierPaymentTotal()
    {
        $userId = Auth::id();

        // Get store-user mapping with store details
        $storeUser = StoreUser::with('store')
            ->where('user_id', $userId)
            ->first();

        if (!$storeUser) {
            return response()->json([
                'totalsByPaymentFor' => [],
                'grandTotal' => 0,
                'service_place_name' => null,
                'message' => 'User is not mapped to any store',
            ]);
        }

        $role = strtolower($storeUser->role);
        $store = $storeUser->store;
        $servicePlacesId = $store->service_places_id ?? null;

        $privilegedRoles = ['admin', 'owner', 'developer'];

        /*
        |--------------------------------------------------------------------------
        | 1️⃣ PAYMENTS TOTAL
        |--------------------------------------------------------------------------
        */
        $paymentQuery = Payment::select(
                'payment_for',
                DB::raw('SUM(amount_paid) as total')
            )
            ->whereDate('created_at', now()->toDateString())
            ->whereNull('deleted_at');

        if (!in_array($role, $privilegedRoles)) {
            $paymentQuery->where('user_id', $userId);

            if ($servicePlacesId) {
                $paymentQuery->where('service_places_id', $servicePlacesId);
            }
        }

        $totalsByPaymentFor = $paymentQuery
            ->groupBy('payment_for')
            ->pluck('total', 'payment_for')
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | 2️⃣ DEPOSIT APPLICATIONS TOTAL
        |--------------------------------------------------------------------------
        | NOTE:
        | service_places_id DOES NOT exist on deposit_payments
        | Filtering is safely done by user only
        */
        $depositTotals = DepositApplication::select(
                'applied_to',
                DB::raw('SUM(amount_applied) as total')
            )
            ->whereDate('applied_at', now()->toDateString())
            ->whereHas('depositPayment', function ($query) use (
                $userId,
                $role,
                $privilegedRoles
            ) {
                if (!in_array($role, $privilegedRoles)) {
                    $query->where('user_id', $userId);
                }
            })
            ->groupBy('applied_to')
            ->pluck('total', 'applied_to')
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | 3️⃣ MERGE PAYMENTS + DEPOSITS
        |--------------------------------------------------------------------------
        */
        $combinedTotals = $totalsByPaymentFor;

        foreach ($depositTotals as $appliedTo => $total) {
            $key = strtolower(trim($appliedTo));

            if (in_array($key, ['room', 'order'])) {
                $combinedTotals[$key] = ($combinedTotals[$key] ?? 0) + $total;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 4️⃣ GRAND TOTAL
        |--------------------------------------------------------------------------
        */
        $grandTotal = collect($combinedTotals)->sum();

        $servicePlaceName = $servicePlacesId
            ? DB::table('service_places')
                ->where('id', $servicePlacesId)
                ->value('name')
            : 'All Service Places';

        return response()->json([
            'totalsByPaymentFor' => $combinedTotals,
            'grandTotal' => $grandTotal,
            'service_place_name' => $servicePlaceName,
        ]);
    }

    public function cashierDailyTotalByServicePlace()
    {
        $userId = Auth::id();
        $today = now()->toDateString();

        /*
        |--------------------------------------------------------------------------
        | DAILY TOTALS PER SERVICE PLACE (AUTH USER)
        |--------------------------------------------------------------------------
        */
        $totalsByServicePlace = Payment::join(
                'service_places',
                'payments.service_places_id',
                '=',
                'service_places.id'
            )
            ->whereDate('payments.created_at', $today)
            ->whereNull('payments.deleted_at')
            ->where('payments.user_id', $userId)
            ->groupBy('service_places.id', 'service_places.name')
            ->select(
                'service_places.name as service_place_name',
                DB::raw('SUM(payments.amount_paid) as total')
            )
            ->get();

        /*
        |--------------------------------------------------------------------------
        | GRAND TOTAL
        |--------------------------------------------------------------------------
        */
        $grandTotal = $totalsByServicePlace->sum('total');

        return response()->json([
            'totalsByServicePlace' => $totalsByServicePlace,
            'grandTotal' => $grandTotal,
            'date' => $today,
        ]);
    }


    public function totalPayment()
    {
        $totalDeposit = Payment::whereDate('created_at', now()->toDateString())
        ->whereNull('deleted_at') // Exclude soft-deleted records
        ->sum('amount_paid'); // Replace 'amount' with your actual column name for the deposit amount
    
        return response()->json([
            'totalDeposit' => $totalDeposit,
        ]);
    }

    public function PaymentByRange(Request $request)
    {
        $request->validate([
            'startDate' => 'nullable|date',
            'endDate' => 'nullable|date',
        ]);
    
        $query = Payment::join('admit_corpses', 'payments.admit_corpses_id', '=', 'admit_corpses.id')
            ->join('invoices', 'invoices.admit_corpses_id', '=', 'admit_corpses.id')
            ->join('users', 'payments.user_id', '=', 'users.id')
            ->select(
                'payments.*', 
                'invoices.discount', 
                'invoices.undertaking', 
                'invoices.total_deposits', 
                'invoices.total_payments', 
                'invoices.outstanding_balance', 
                'invoices.total_charges', 
                'admit_corpses.name', 
                'admit_corpses.number', 
                'admit_corpses.age', 
                'admit_corpses.discharge', 
                'admit_corpses.dischargeDate', 
                'admit_corpses.occupant_type', 
                'users.FullName as createdBy'
            )
            ->whereNull('admit_corpses.deleted_at'); // Exclude soft-deleted records
    
        if ($request->filled('startDate')) {
            $query->whereDate('payments.created_at', '>=', $request->startDate);
        }
    
        if ($request->filled('endDate')) {
            $query->whereDate('payments.created_at', '<=', $request->endDate);
        }
    
        $data = $query->get();
    
        return response()->json($data);
    }
    

    public function paymentFilter($parameter)
    {
        $filter = Payment::join('admit_corpses', 'payments.admit_corpses_id', '=', 'admit_corpses.id')
            ->join('invoices', 'invoices.admit_corpses_id', '=', 'admit_corpses.id')
            ->join('users', 'payments.user_id', '=', 'users.id')
            ->select(
                'payments.*', 
                'invoices.*', 
                'admit_corpses.name', 
                'admit_corpses.number', 
                'admit_corpses.lhims_no', 
                'admit_corpses.discharge', 
                'admit_corpses.occupant_type', 
                'users.FullName as createdBy'
            )
            ->whereNull('admit_corpses.deleted_at')
            ->where(function ($query) use ($parameter) {
                $query->where('admit_corpses.name', 'like', '%' . $parameter . '%') // Added table prefix for clarity
                      ->where('admit_corpses.number', 'like', '%' . $parameter . '%') // Added table prefix for clarity
                      ->where('admit_corpses.lhims_no', 'like', '%' . $parameter . '%') // Added table prefix for clarity
                      ->orWhere('payments.reference', 'like', '%' . $parameter . '%'); // Added table prefix for clarity
            })
            ->get();
    
        return $filter;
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
    

    public function processRoomPayment(Request $request)
    {
        $validated = $request->validate([
            'checkin_id' => 'required|exists:checkins,id',
            'amount_paid' => 'required|numeric|min:0',
            'previous_payment' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'reference' => 'nullable|string|max:255',
            'comment' => 'nullable|string',
            'service_places_id' => 'required|exists:service_places,id',
            'outstanding_balance' => 'required|numeric|min:0',
            'total_bill' => 'required|numeric|min:0',
            'room_amount' => 'required|numeric|min:0',
            'order_amount' => 'required|numeric|min:0',
            'createdBy' => 'required|string',
            'extend' => 'nullable|string|in:Yes,No',
            'extended_days' => 'nullable|integer|min:0',
            'new_departure_date' => 'nullable|date',
            'new_meal_plan' => 'nullable|string',
            'paid' => 'nullable|boolean',
            'transaction_token' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id', // Add this validation
        ]);

        DB::beginTransaction();

        try {
            // Prevent duplicate token usage
            if (Payment::where('transaction_token', $validated['transaction_token'])->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Duplicate payment attempt blocked',
                ], 409);
            }

            $checkin = Checkin::with('payments')->findOrFail($validated['checkin_id']);

            $paymentCount = $checkin->payments->count() + 1;
            $paymentReference = 'PAY-RM-' . now()->format('Ymd') . $validated['checkin_id'] . '-' . $paymentCount;

            // Use the user_id from request or fallback to authenticated user
            $userId = $validated['user_id'] ?? auth()->id();
            
            if (!$userId) {
                throw new \Exception('User authentication required');
            }

            $payment = Payment::create([
                'checkin_id' => $checkin->id,
                'total_bill' => $validated['total_bill'],
                'amount_paid' => (float) $validated['amount_paid'],
                'outstanding_balance' => max(0, $validated['outstanding_balance']),
                'previous_payment' => $validated['previous_payment'],
                'user_id' => $userId, // Use the determined user ID
                'reference' => $validated['reference'] ?? $paymentReference,
                'type' => $checkin->extend === 'Yes' ? 'extension' : 'initial',
                'payment_method' => $validated['payment_method'],
                'payment_for' => 'room',
                'room_amount' => (float) $validated['room_amount'],
                'order_amount' => 0,
                'duration' => $validated['extended_days'] ?? 0,
                'comment' => $validated['comment'] ?? null,
                'service_places_id' => $validated['service_places_id'],
                'createdBy' => $validated['createdBy'],
                'transaction_token' => $validated['transaction_token'],
            ]);

            $outstanding = $validated['outstanding_balance'];

            $checkin->update([
                'paid' => ($outstanding == 0) ? 1 : 0,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Room payment(s) processed successfully',
                'amount_paid' => $validated['amount_paid'],
                'outstanding_balance' => $outstanding,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Payment failed: ' . $e->getMessage(),
                'error_details' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function processOrderPayment(Request $request)
    {
        $validated = $request->validate([
            'checkin_id' => 'required|exists:checkins,id',
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id',
            'amount_paid' => 'required|numeric|min:0',
            'previous_payment' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'reference' => 'nullable|string|max:255',
            'comment' => 'nullable|string',
            'service_places_id' => 'required|exists:service_places,id',
            'outstanding_balance' => 'required|numeric|min:0',
            'total_bill' => 'required|numeric|min:0',
            'room_amount' => 'required|numeric|min:0',
            'order_amount' => 'required|numeric|min:0',
            'createdBy' => 'required|string',
            'extend' => 'nullable|string|in:Yes,No',
            'extended_days' => 'nullable|integer|min:0',
            'new_departure_date' => 'nullable|date',
            'new_meal_plan' => 'nullable|string',
            'paid' => 'nullable|boolean',
            'transaction_token' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
        ]);

        DB::beginTransaction();

        try {
            $checkin = Checkin::with(['orders', 'payments'])->findOrFail($validated['checkin_id']);
            $totalOrderAmount = 0;

            // Use the user_id from request or fallback to authenticated user
            $userId = $validated['user_id'] ?? auth()->id();
            
            if (!$userId) {
                throw new \Exception('User authentication required');
            }

            $baseToken = $validated['transaction_token'];
            $orderCount = 0;

            foreach ($validated['order_ids'] as $orderId) {
                $orderCount++;
                $uniqueToken = $baseToken . '-ORDER-' . $orderId . '-' . $orderCount;
                
                // Check for duplicate token for this specific payment
                if (Payment::where('transaction_token', $uniqueToken)->exists()) {
                    throw new \Exception("Duplicate payment attempt blocked for order $orderId");
                }

                $order = Order::findOrFail($orderId);
                $totalOrderAmount += $order->cartTotal;

                Payment::create([
                    'order_id' => $orderId,
                    'total_bill' => $validated['total_bill'],
                    'amount_paid' => $validated['amount_paid'],
                    'checkin_id' => $checkin->id,
                    'user_id' => $userId,
                    'reference' => $validated['reference'] ?? 'PAY-OR-' . now()->format('YmdHis') . $orderId,
                    'type' => 'Order payment',
                    'payment_method' => $validated['payment_method'],
                    'payment_for' => 'order',
                    'room_amount' => 0,
                    'order_amount' => $validated['order_amount'],
                    'outstanding_balance' => max(0, $validated['outstanding_balance']),
                    'previous_payment' => $validated['previous_payment'],
                    'duration' => $validated['extended_days'] ?? 0,
                    'comment' => $validated['comment'] ?? null,
                    'service_places_id' => $validated['service_places_id'],
                    'createdBy' => $validated['createdBy'],
                    'transaction_token' => $uniqueToken, // Use unique token for each payment
                ]);

                $order->update(['paid' => $validated['amount_paid'] >= $order->cartTotal ? 1 : 0]);
            }

            $outstanding = $validated['outstanding_balance'];

            $checkin->update([
                'paid' => ($outstanding == 0) ? 1 : 0,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order payment(s) processed successfully',
                'amount_paid' => $validated['amount_paid'],
                'outstanding_balance' => $outstanding,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Payment failed: ' . $e->getMessage(),
                'error_details' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function processCombinedPayment(Request $request)
    {
        $validated = $request->validate([
            'checkin_id' => 'required|exists:checkins,id',
            'order_ids' => 'nullable|array',
            'order_ids.*' => 'exists:orders,id',
            'room_amount' => 'required|numeric|min:0',
            'order_amount' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'previous_payment' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'reference' => 'nullable|string|max:255',
            'comment' => 'nullable|string',
            'service_places_id' => 'required|exists:service_places,id',
            'total_bill' => 'required|numeric|min:0',
            'createdBy' => 'required|string',
            'extend' => 'nullable|string|in:Yes,No',
            'extended_days' => 'nullable|integer|min:0',
            'new_departure_date' => 'nullable|date',
            'new_meal_plan' => 'nullable|string',
            'paid' => 'nullable|boolean',
            'transaction_token' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
        ]);

        DB::beginTransaction();

        try {
            $baseToken = $validated['transaction_token'];

            // Check if base token already used (prevent entire batch duplication)
            if (Payment::where('transaction_token', 'LIKE', $baseToken . '%')->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Duplicate payment attempt blocked',
                ], 409);
            }

            $checkin = Checkin::with(['orders', 'payments'])->findOrFail($validated['checkin_id']);

            // Use the user_id from request or fallback to authenticated user
            $userId = $validated['user_id'] ?? auth()->id();
            
            if (!$userId) {
                throw new \Exception('User authentication required');
            }

            $totalAmountPaid = 0;

            // Save room payment
            if ($validated['room_amount'] > 0) {
                $roomToken = $baseToken . '-ROOM';
                
                if (Payment::where('transaction_token', $roomToken)->exists()) {
                    throw new \Exception('Duplicate room payment attempt blocked');
                }

                Payment::create([
                    'checkin_id' => $checkin->id,
                    'total_bill' => $validated['total_bill'],
                    'amount_paid' => $validated['room_amount'],
                    'outstanding_balance' => 0,
                    'previous_payment' => $validated['previous_payment'],
                    'user_id' => $userId,
                    'reference' => $validated['reference'] ?? 'PAY-RM-' . now()->format('YmdHis'),
                    'type' => $checkin->extend === 'Yes' ? 'extension' : 'initial',
                    'payment_method' => $validated['payment_method'],
                    'payment_for' => 'room',
                    'room_amount' => $validated['room_amount'],
                    'order_amount' => 0,
                    'duration' => $validated['extended_days'] ?? 0,
                    'comment' => $validated['comment'] ?? null,
                    'service_places_id' => $validated['service_places_id'],
                    'createdBy' => $validated['createdBy'],
                    'transaction_token' => $roomToken,
                ]);
                
                $totalAmountPaid += $validated['room_amount'];
            }

            // Save order payments - REMOVE DUPLICATES first
            if (!empty($validated['order_ids'])) {
                // Remove duplicate order IDs
                $uniqueOrderIds = array_unique($validated['order_ids']);
                $orderCount = 0;
                
                foreach ($uniqueOrderIds as $orderId) {
                    $orderCount++;
                    $orderToken = $baseToken . '-ORDER-' . $orderId . '-' . $orderCount;
                    
                    if (Payment::where('transaction_token', $orderToken)->exists()) {
                        throw new \Exception("Duplicate order payment attempt blocked for order $orderId");
                    }

                    $order = Order::findOrFail($orderId);

                    Payment::create([
                        'order_id' => $orderId,
                        'total_bill' => $validated['total_bill'],
                        'amount_paid' => $validated['order_amount'],
                        'checkin_id' => $checkin->id,
                        'user_id' => $userId,
                        'reference' => $validated['reference'] ?? 'PAY-OR-' . now()->format('YmdHis') . $orderId,
                        'type' => 'Order payment',
                        'payment_method' => $validated['payment_method'],
                        'payment_for' => 'order',
                        'room_amount' => 0,
                        'order_amount' => $validated['order_amount'],
                        'outstanding_balance' => 0,
                        'previous_payment' => $validated['previous_payment'],
                        'duration' => $validated['extended_days'] ?? 0,
                        'comment' => $validated['comment'] ?? null,
                        'service_places_id' => $validated['service_places_id'],
                        'createdBy' => $validated['createdBy'],
                        'transaction_token' => $orderToken,
                    ]);

                    $order->update(['paid' => 1]);
                    
                    $totalAmountPaid += $validated['order_amount'];
                }
            }

            // Calculate total amount paid in this transaction
            $transactionTotalPaid = $validated['room_amount'] + 
                                ($validated['order_amount'] * count($validated['order_ids'] ?? []));

            // Verify this is a full payment
            $expectedTotal = $validated['total_bill'] - $validated['previous_payment'];
            
            if ($transactionTotalPaid < $expectedTotal) {
                throw new \Exception('This is a partial payment. Full payment amount required.');
            }

            // Calculate outstanding balance (should be 0 for full payment)
            $totalPaidFromPayments = Payment::where('checkin_id', $checkin->id)->sum('amount_paid');
            $outstanding = max(0, $validated['total_bill'] - $totalPaidFromPayments);

            // Since this is a FULL PAYMENT, update checkin paid = 1
            $checkin->update([
                'paid' => 1, // Mark as fully paid
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Full payment processed successfully',
                'outstanding_balance' => $outstanding,
                'total_amount_paid' => $totalPaidFromPayments,
                'payment_type' => 'full',
                'checkin_paid_status' => 1
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Payment failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    // private function calculateTotalBill(Checkin $checkin): float
    // {
    //     $room = $checkin->room;

    //     if (!$room) {
    //         return 0; // no room assigned
    //     }

    //     $initialMealPlan = strtolower($checkin->meal ?? 'none');
    //     $initialRate = (float) ($room->{$initialMealPlan} ?? 0);
    //     $initialCharge = $initialRate * (int) $checkin->duration;

    //     $extensionCharge = 0;
    //     if ($checkin->extend === 'Yes') {
    //         $extendedMealPlan = strtolower($checkin->new_meal_plan ?? 'none');
    //         $extensionRate = (float) ($room->{$extendedMealPlan} ?? 0);
    //         $extensionCharge = $extensionRate * (int) ($checkin->extended_days ?? 0);
    //     }

    //     return $initialCharge + $extensionCharge;
    // }


    /**
     * Display the specified resource.
     *
     * @param  \App\payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function show(payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function edit(payment $payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\payment  $payment
     * @return \Illuminate\Http\Response
     */

        // SOFT DELETE
        public function softDelete($id){

            $softDelete = payment::destroy($id);
            if ($softDelete) {
                $response = $this->successfulMessage(200, 'Archived Successfully', true,0, $softDelete);
            } else {
    
                $response = $this->notFoundMessage();
            }
            return response($response);
        }
    
        //    GET SOFT DELETED ITEMS
        public function softDeleted()
        {
            $softDeleted = Payment::onlyTrashed()->get();
    
            return response($softDeleted);
        }

        public function searchSoftDeletedPayment($parameter)
        {
        $filter = Payment::onlyTrashed()
                ->where('reference', 'like', '%'.$parameter.'%')
                ->orderBy('created_at', 'asc')
                ->get();

            return $filter;
        }
        
    
        // RESTORE SOFT DELETED ITEMS
        public function restore($id){
    
            $restore = Payment::onlyTrashed()->find($id);
    
            if (!is_null($restore)) {
    
                $restore->restore();
            } else {
    
                return response($restore);
            }
        }
    
        public function permanentDeleteSoftDeleted($id)
        {
            $deleteSoftDeletedPermanent = Payment::onlyTrashed()->find($id);
    
            if (!is_null($deleteSoftDeletedPermanent)) {
    
                $deleteSoftDeletedPermanent->forceDelete();
                $response = $this->successfulMessage(200, 'Successfully deleted', true, 0, $deleteSoftDeletedPermanent);
            } else {
    
                return response($response);
            }
            return response($response);
        }
    
    
        // MESSAGE
        private function notFoundMessage()
        {
            return [
                'code' => 404,
                'message' => 'Note not found',
                'success' => false,
            ];
    
        }
    
        private function successfulMessage($code, $message, $status, $count, $payload)
        {
    
            return [
                'code' => $code,
                'message' => $message,
                'success' => $status,
                'count' => $count,
                'data' => $payload,
            ];
        }
}
