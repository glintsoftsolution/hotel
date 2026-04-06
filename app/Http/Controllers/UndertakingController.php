<?php

namespace App\Http\Controllers;

use App\undertaking;
use App\invoice;
use App\admitCorpse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UndertakingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $undertaking = undertaking()
        // ->join('admit_corpses', 'undertakings.user_id', '=', 'admit_corpses.id')
        // ->join('users', 'undertakings.admit_corpses_id', '=', 'users.id')
        // ->where('undertakings.status', 'pending')
        // ->select('undertakings.*', 'admit_corpses.name','users.FullName')

        // ->get();
    }

    public function undertakingList() 
    {
        $undertaking = Undertaking::query()
            ->join('admit_corpses', 'undertakings.admit_corpses_id', '=', 'admit_corpses.id')
            ->join('users', 'undertakings.user_id', '=', 'users.id')
            ->where('undertakings.status', 'pending')
            ->get();
    
        return $undertaking;
    }
    

    // public function admissionList() 
    // {
    //     $admitCorpse = AdmitCorpse::with([
    //         'patientServiceCharge' => function ($query) {
    //             $query->join('mortuary_services', 'patient_service_charges.mortuary_services_id', '=', 'mortuary_services.id')
    //                 ->select(
    //                     'patient_service_charges.*',
    //                     'mortuary_services.name as service_name', 
    //                     'mortuary_services.service_type'
    //                 );
    //         },
    //         'depositPayment'
    //     ])
    //     ->join('users', 'admit_corpses.user_id', '=', 'users.id')
    //     ->join('outstanding_bills', 'admit_corpses.id', '=', 'outstanding_bills.admit_corpses_id')
    //     ->select('admit_corpses.*', 'outstanding_bills.amount as outstanding_bills', 'users.FullName as createdBy') // Include `admit_corpses.*` to avoid missing fields
    //     ->where('admit_corpses.discharge', 'No')
    //     ->get();
    
    //     return $admitCorpse;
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

    public function store(Request $request)
    {
        DB::beginTransaction();
    
        try {
            // Get the authenticated user's ID
            $userId = auth()->id();
            $userName = auth()->user()->FullName;
    
            // Validate the incoming data
            $validatedData = $request->validate([
                'admit_corpses_id' => 'required|exists:admit_corpses,id',
                'approved_amount' => 'required|numeric|min:0',
                'total_amount' => 'required|numeric|min:0',
                'remaining_balance' => 'required|numeric|min:0',
                'notes' => 'nullable|string',
            ]);
    
            // Check if there's already a pending undertaking for this admit_corpses_id
            $existingPending = Undertaking::where('admit_corpses_id', $validatedData['admit_corpses_id'])
                                        ->where('status', 'pending')
                                        ->exists();
    
            if ($existingPending) {
                return response()->json([
                    'message' => 'Cannot create new undertaking. There is already a pending undertaking for this corpse.',
                ], 409); // 409 Conflict status code
            }
    
            // Create the deposit record
            $payment = new Undertaking();
            $payment->admit_corpses_id = $validatedData['admit_corpses_id'];
            $payment->total_amount = $validatedData['total_amount'];
            $payment->approved_amount = $validatedData['approved_amount'];
            $payment->remaining_balance = $validatedData['remaining_balance'];
            $payment->notes = $validatedData['notes'] ?? null;
            $payment->user_id = $userId; 
            $payment->approvedBy = $userName; 
            $payment->date = now(); 
            $payment->status = 'pending';
            $payment->save();
    
            // Generate the reference number after saving the payment
            $currentDate = now()->format('Ymd');
            $payment->installment_number = "{$payment->id}";
            $payment->save();
    
            // Update AdmitCorpse if there's remaining balance
            if ($validatedData['remaining_balance'] > 0) {
                $admitCorpse = AdmitCorpse::find($validatedData['admit_corpses_id']);
                $admitCorpse->payment_type = 'undertaking';
                $admitCorpse->save();
            }
            
            DB::commit();
    
            return response()->json([
                'message' => 'Undertaking paid successfully, invoice updated, and admission discharged.',
                'reference' => $payment->installment_number,
            ], 200);
    
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to process payment.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\undertaking  $undertaking
     * @return \Illuminate\Http\Response
     */
    public function show(undertaking $undertaking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\undertaking  $undertaking
     * @return \Illuminate\Http\Response
     */
    public function edit(undertaking $undertaking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\undertaking  $undertaking
     * @return \Illuminate\Http\Response
     */

    public function update(Request $request, $id)
    {
        $undertaking = undertaking::findOrFail($id);
        $undertaking->update($request->all()); 
        return $undertaking;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\undertaking  $undertaking
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $store = undertaking::findOrFail($id);
        $store->delete();

        return 204;
    }
}
