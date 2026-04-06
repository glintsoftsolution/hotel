<?php

namespace App\Http\Controllers;

use App\discount;
use App\invoice;
use App\admitCorpse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DiscountController extends Controller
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

    public function countDiscounts(Request $request)
    {
        $user = auth()->user();
        
        if ($user->is_admin) {
            // Admin - count all today's transactions
            $count = Transaction::whereDate('created_at', today())->count();
        } else {
            // Regular user - count only their transactions today
            $count = Transaction::where('user_id', $user->id)
                        ->whereDate('created_at', today())
                        ->count();
        }
        
        return response()->json(['discount_count' => $count]);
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
    public function store(Request $request)
    {
        DB::beginTransaction(); // Start a transaction
    
        try {
            // Get the authenticated user's ID
            // $userId = auth()->id();
            // $userName = auth()->FullName();
    
            // Validate the incoming data
            $validatedData = $request->validate([
                'admit_corpses_id' => 'required|exists:admit_corpses,id',
                'amount' => 'required|numeric|min:0',
                'user_id' => 'required|exists:users,id',
                'createdBy' => 'required',
            ]);
    
            // Create the deposit record
            $payment = new Discount();
            $payment->admit_corpses_id = $validatedData['admit_corpses_id'];
            $payment->amount = $validatedData['amount'];
            $payment->user_id =  $validatedData['user_id']; 
            $payment->createdBy = $validatedData['createdBy'];
            $payment->date = now(); 
            $payment->save();
    
            // Generate the reference number after saving the payment
            $currentDate = now()->format('Ymd'); // Format as YYYYMMDD
            $payment->reference = "E{$currentDate}{$payment->id}";
            $payment->save(); // Update the record with the generated reference

            // Update the invoice's deposit field using DB::increment
            $updated = DB::table('invoices')
            ->where('admit_corpses_id', $validatedData['admit_corpses_id'])
            ->update([
                'total_payments' => DB::raw('total_payments + ' . $validatedData['amount']),
                'outstanding_balance' => DB::raw('outstanding_balance - ' . $validatedData['amount']),
                'discount' => DB::raw('discount + ' . $validatedData['amount']),
            ]);
        
            if ($updated === 0) {
                throw new \Exception('Invoice not found or could not be updated.');
            }
        
            // Commit the transaction
            DB::commit(); // Commit the transaction after saving data

            // Return success response
            return response()->json([
                'message' => 'Discount paid successfully, invoice updated, and admission discharged.',
                'reference' => $payment->reference, // Include the reference in the response
            ], 200);
    
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction on error
    
            // Return error response
            return response()->json([
                'message' => 'Failed to process payment.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function cashierDiscounttTotal()
    {
        $totalDiscount = Discount::where('user_id', Auth::id()) // Filter by authenticated user
        ->whereDate('created_at', Carbon::today())
            ->sum('amount'); // Sum the deposit amounts (replace 'amount' with the actual column name)

        return response()->json([
            'totalDiscount' => $totalDiscount,
        ]);
    }

    public function totalDiscount()
    {
        $totalDiscount = Discount::whereDate('created_at', now()->toDateString())
        ->whereDate('created_at', Carbon::today())
            ->sum('amount'); // Replace 'amount' with your actual column name for the deposit amount
    
        return response()->json([
            'totalDiscount' => $totalDiscount,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\discount  $discount
     * @return \Illuminate\Http\Response
     */
    public function show(discount $discount)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\discount  $discount
     * @return \Illuminate\Http\Response
     */
    public function edit(discount $discount)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\discount  $discount
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $discount = discount::findOrFail($id);
        $discount->update($request->all()); 
        return $discount;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\discount  $discount
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $discount = discount::findOrFail($id);
        $discount->delete();

        return 204;
    }
}
