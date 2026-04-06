<?php

namespace App\Http\Controllers;

use App\depositPayment;
use App\checkin;
use App\Models\DepositApplication;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;


class DepositPaymentController extends Controller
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

    public function countDepositPayment(Request $request)
    {
        $user = auth()->user();
        
        if ($user->is_admin) {
            // Admin - count all today's transactions
            $count = DepositPayment::whereDate('created_at', today())->count();
        } else {
            // Regular user - count only their transactions today
            $count = DepositPayment::where('user_id', $user->id)
                        ->whereDate('created_at', today())
                        ->count();
        }
        
        return response()->json(['discount_count' => $count]);
    }

    public function depositPaymentByRange(Request $request)
    {
        $request->validate([
            'startDate' => 'nullable|date',
            'endDate' => 'nullable|date',
        ]);

        $query = DepositPayment::join('checkins', 'deposit_payments.checkin_id', '=', 'checkins.id')
            ->join('users', 'deposit_payments.user_id', '=', 'users.id')
            ->leftJoin('deposit_applications', 'deposit_payments.id', '=', 'deposit_applications.deposit_payment_id')
            ->select(
                'deposit_payments.*',
                'checkins.name as guest_name',
                'users.FullName as createdBy',
                'deposit_applications.amount_applied',
                'deposit_applications.applied_to',
                'deposit_applications.transaction_token',
                'deposit_applications.applied_at'
            )
            ->whereNull('checkins.deleted_at');

        if ($request->filled('startDate')) {
            $query->whereDate('deposit_payments.payment_date', '>=', $request->startDate);
        }

        if ($request->filled('endDate')) {
            $query->whereDate('deposit_payments.payment_date', '<=', $request->endDate);
        }

        $data = $query->get();

        return response()->json($data);
    }


    // public function depositPaymentFilter($parameter)
    // {
    //     $filter = DepositPayment::join('admit_corpses', 'deposit_payments.admit_corpses_id', '=', 'admit_corpses.id')
    //         ->join('users', 'deposit_payments.user_id', '=', 'users.id')
    //         ->select(
    //             'deposit_payments.*', 
    //             'admit_corpses.name', 
    //             'admit_corpses.discharge', 
    //             'admit_corpses.occupant_type', 
    //             'users.FullName as createdBy'
    //         )
    //         ->where(function ($query) use ($parameter) {
    //             $query->where('admit_corpses.name', 'like', '%' . $parameter . '%') // Added table prefix for clarity
    //                   ->orWhere('deposit_payments.reference', 'like', '%' . $parameter . '%'); // Added table prefix for clarity
    //         })
    //         ->whereNull('admit_corpses.deleted_at')
    //         ->get();
    
    //     return $filter;
    // }
    

    // public function cashierDepositTotal()
    // {
    //     $totalDeposit = DepositPayment::where('user_id', Auth::id()) // Filter by authenticated user
    //     ->whereDate('created_at', Carbon::today())
    //         ->sum('amount'); // Sum the deposit amounts (replace 'amount' with the actual column name)

    //     return response()->json([
    //         'totalDeposit' => $totalDeposit,
    //     ]);
    // }

    // public function totalDeposit()
    // {
    //     $totalDeposit = DepositPayment::whereDate('created_at', now()->toDateString())
    //     ->whereDate('created_at', Carbon::today())
    //         ->sum('amount'); // Replace 'amount' with your actual column name for the deposit amount
    
    //     return response()->json([
    //         'totalDeposit' => $totalDeposit,
    //     ]);
    // }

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

    private function generateTransactionToken()
    {
        return (string) Str::uuid();
    }

    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'checkin_id'     => 'required|exists:checkins,id',
    //         'totalAmount'    => 'required|numeric|min:0',
    //         'createdBy'      => 'required|string',
    //         'paymentMethod'  => 'required|string',
    //         'deposit_applications' => 'array'
    //     ]);

    //     DB::beginTransaction();

    //     try {
    //         // Find checkin
    //         $checkin = Checkin::findOrFail($validated['checkin_id']);

    //         // Get last DepositPayment id and increment
    //         $lastPayment = DepositPayment::latest('id')->first();
    //         $nextId = $lastPayment ? $lastPayment->id + 1 : 1;

    //         // Create formatted reference
    //         $formattedReference = 'PAY-DP-' . now()->format('Ymd') . $checkin->id . '-' . $nextId;

    //         // Save the deposit payment
    //         $depositPayment = DepositPayment::create([
    //             'checkin_id'     => $checkin->id,
    //             'total_amount'   => $validated['totalAmount'],
    //             'createdBy'      => $validated['createdBy'],
    //             'payment_method' => $validated['paymentMethod'],
    //             'reference'      => $formattedReference,
    //             'user_id'        => Auth::id(),
    //         ]);

    //         // Apply deposit applications sent from frontend
    //         if ($request->has('deposit_applications')) {
    //             foreach ($request->deposit_applications as $application) {
    //                 DepositApplication::create([
    //                     'deposit_payment_id' => $depositPayment->id,
    //                     'checkin_id'         => $checkin->id,
    //                     'applied_to'         => $application['applied_to'],
    //                     'amount_applied'     => $application['amount_applied'],
    //                     'transaction_token'  => $application['transaction_token'] ?? 'ROOM_PAYMENT_' . $depositPayment->id,
    //                     'created_by'         => $validated['createdBy'],
    //                 ]);
    //             }
    //         }

    //         $outstanding = $validated['outstanding_balance'];

    //         $checkin->update([
    //             'paid' => ($outstanding == 0) ? 1 : 0,
    //         ]);

    //         DB::commit();

    //         return response()->json([
    //             'success'        => true,
    //             'message'        => 'Deposit recorded successfully',
    //             'depositPayment' => $depositPayment,
    //             'applications'   => $depositPayment->applications,
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to record deposit',
    //             'error'   => $e->getMessage(),
    //         ], 500);
    //     }
    // }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'checkin_id'         => 'required|exists:checkins,id',
            'totalAmount'        => 'required|numeric|min:0',
            'createdBy'          => 'required|string',
            'paymentMethod'      => 'required|string',
            'outstanding_balance' => 'required|numeric|min:0', // Add this line
            'deposit_applications' => 'array'
        ]);

        DB::beginTransaction();

        try {
            // Find checkin
            $checkin = Checkin::findOrFail($validated['checkin_id']);

            // Get last DepositPayment id and increment
            $lastPayment = DepositPayment::latest('id')->first();
            $nextId = $lastPayment ? $lastPayment->id + 1 : 1;

            // Create formatted reference
            $formattedReference = 'PAY-DP-' . now()->format('Ymd') . $checkin->id . '-' . $nextId;

            // Save the deposit payment
            $depositPayment = DepositPayment::create([
                'checkin_id'     => $checkin->id,
                'total_amount'   => $validated['totalAmount'],
                'createdBy'      => $validated['createdBy'],
                'payment_method' => $validated['paymentMethod'],
                'reference'      => $formattedReference,
                'user_id'        => Auth::id(),
            ]);

            // Apply deposit applications sent from frontend
            if ($request->has('deposit_applications')) {
                foreach ($request->deposit_applications as $application) {
                    DepositApplication::create([
                        'deposit_payment_id' => $depositPayment->id,
                        'checkin_id'         => $checkin->id,
                        'applied_to'         => $application['applied_to'],
                        'amount_applied'     => $application['amount_applied'],
                        'transaction_token'  => $application['transaction_token'] ?? 'ROOM_PAYMENT_' . $depositPayment->id,
                        'created_by'         => $validated['createdBy'],
                    ]);
                }
            }

            // ✅ Use the outstanding_balance from request to update checkin paid status
            $outstanding = $validated['outstanding_balance'];

            $checkin->update([
                'paid' => ($outstanding == 0) ? 1 : 0,
            ]);

            DB::commit();

            return response()->json([
                'success'        => true,
                'message'        => 'Deposit recorded successfully',
                'depositPayment' => $depositPayment,
                'applications'   => $depositPayment->applications,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to record deposit',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

        /**
     * Display the specified resource.
     *
     * @param  \App\depositPayment  $depositPayment
     * @return \Illuminate\Http\Response
     */
    public function show(depositPayment $depositPayment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\depositPayment  $depositPayment
     * @return \Illuminate\Http\Response
     */
    public function edit(depositPayment $depositPayment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\depositPayment  $depositPayment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, depositPayment $depositPayment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\depositPayment  $depositPayment
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $category = depositPayment::findOrFail($id);
        $category->delete();

        return 204;
       }

        // SOFT DELETE
        public function softDelete($id){

            $softDelete = depositPayment::destroy($id);
            if ($softDelete) {
                $response = $this->successfulMessage(200, 'Archived Successfully', true,0, $softDelete);
            } else {

                $response = $this->notFoundMessage();
            }
            return response($response);
        }


        // public function softDelete(Request $request, $id)
        // {
        //     try {
        //         // Find the admitCorpse record by its ID
        //         $admitCorpse = AdmitCorpse::findOrFail($id);

        //         // Validate the request (ensure `admit_corpses_id` is provided)
        //         $validated = $request->validate([
        //             'admit_corpses_id' => 'required|integer',
        //             'amount_paid' => 'nullable|numeric',
        //         ]);

        //         // Find the corresponding invoice
        //         $invoice = Invoice::where('admit_corpses_id', $validated['admit_corpses_id'])->first();

        //         if (!$invoice) {
        //             return response()->json(['message' => 'Invoice not found'], 404);
        //         }

        //         // Get the payment amount (default to 0 if not provided)
        //         $totalDeposit = $validated['amount'] ?? 0;

        //         // Reduce the total_deposits amount
        //         $invoice->update([
        //             'total_deposits' => max(0, $invoice->total_deposits - $totalDeposit), // Ensure it doesn't go negative
        //             'status' => 'pending',
        //         ]);

        //         // Perform soft delete
        //         $softDelete = depositPayment::destroy($id);

        //         if ($softDelete) {
        //             $response = $this->successfulMessage(200, 'Archived Successfully', true, 0, $softDelete);
        //         } else {
        //             $response = $this->notFoundMessage();
        //         }

        //         return response($response);

        //     } catch (\Exception $e) {
        //         return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        //     }
        // }

        //    GET SOFT DELETED ITEMS
        public function softDeleted()
        {
            // $softDeleted = Payment::onlyTrashed()->get();

            $softDeleted = depositPayment::with('PaymentDetail.product')
            ->PaymentBy('created_at', 'desc')
            ->onlyTrashed()
            ->get();

            return response($softDeleted);
        }

        // RESTORE SOFT DELETED ITEMS
        public function restore($id){

            $restore = depositPayment::onlyTrashed()->find($id);

            if (!is_null($restore)) {

                $restore->restore();
            } else {

                return response($restore);
            }
            }

            public function permanentDeleteSoftDeleted($id)
            {
                $deleteSoftDeletedPermanent = depositPayment::onlyTrashed()->find($id);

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
