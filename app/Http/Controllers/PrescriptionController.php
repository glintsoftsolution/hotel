<?php

namespace App\Http\Controllers;

use App\prescription;
use App\stockedItem;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class PrescriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return prescription::All();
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
        DB::beginTransaction();
        
        try {
            $validated = $request->validate([
                'prescription' => 'required|array',
                'prescription.*.admit_corpses_id' => 'required|integer',
                'prescription.*.product_id' => 'required|integer',
                'prescription.*.stocked_item_id' => 'required|integer',
                'prescription.*.userName' => 'required|string',  // createdBy from frontend
                'prescription.*.createdBy' => 'sometimes|string', // additional field
                // 'prescription.*.store_user_id' => 'sometimes|integer'
            ]);
    
            $savedPrescriptions = [];
            $currentDate = now()->toDateTimeString();
    
            foreach ($request->input('prescription') as $item) {
                $stocked = $item['stocked'] ?? true;
                $updatedStock = $item['oldStock'];
    
                if ($stocked) {
                    $affected = DB::table('stocked_items')
                        ->where('id', $item['stocked_item_id'])
                        ->where('store_id', $item['store_id'])
                        ->decrement('stock', $item['leastIssueQty']);
    
                    if ($affected === 0) {
                        throw new \Exception("Failed to update stock for item ID: {$item['stocked_item_id']}");
                    }
    
                    $updatedStock = DB::table('stocked_items')
                        ->where('id', $item['stocked_item_id'])
                        ->value('stock');
                }
    
                $prescriptionData = [
                    'admit_corpses_id' => $item['admit_corpses_id'],
                    'product_id' => $item['product_id'],
                    'stocked_item_id' => $item['stocked_item_id'],
                    'name' => $item['name'],
                    // 'stocked' => $stocked,
                    'SpriceSingle' => $item['SpriceSingle'],
                    'CpriceSingle' => $item['CpriceSingle'],
                    'leastIssueQty' => $item['leastIssueQty'],
                    'oldStock' => $item['oldStock'],
                    'newStock' => $updatedStock,
                    'userName' => $item['userName'], // createdBy from frontend
                    'client' => $item['client'] ?? null,
                    'returned' => $item['returned'] ?? 'No',
                    'store_id' => $item['store_id'],
                    'dept_id' => $item['dept_id'] ?? 1,
                    // 'createdBy' => $item['createdBy'] ?? $item['userName'], // Fallback to userName
                ];
    
                $prescription = Prescription::create($prescriptionData);
                $savedPrescriptions[] = $prescription;
            }
    
            DB::commit();
    
            return response()->json([
                'success' => true,
                'message' => 'Prescriptions saved successfully',
                'data' => $savedPrescriptions
            ], 201);
    
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error' => 'Failed to save prescriptions: ' . $e->getMessage(),
                'validation_errors' => $e instanceof \Illuminate\Validation\ValidationException 
                    ? $e->errors() 
                    : null
            ], 500);
        }
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\prescription  $prescription
     * @return \Illuminate\Http\Response
     */
    public function show(prescription $prescription)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\prescription  $prescription
     * @return \Illuminate\Http\Response
     */
    public function edit(prescription $prescription)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\prescription  $prescription
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, prescription $prescription)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\prescription  $prescription
     * @return \Illuminate\Http\Response
     */
    public function destroy(prescription $prescription)
    {
        //
    }
}
