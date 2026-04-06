<?php

namespace App\Http\Controllers;

use App\stockAdjustment;
use App\stockAdjustmentDetail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StockAdjustmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $stockAdjustment = stockAdjustment::with('stockAdjustmentDetail.product')
        ->orderBy('created_at', 'desc')
        ->get();

        return $stockAdjustment;
    }

    public function mainStoresAdjustments()
    {
        $stockAdjustment = stockAdjustment::select()
        ->with(['stockAdjustmentDetail'  => function ($query) {
            $query->join('products', 'stock_adjustment_details.product_id', '=', 'products.id')
            ->join('stores', 'stores.id', '=', 'stock_adjustment_details.store_id')
            ->select(
                'stock_adjustment_details.*',
                'products.name as product_name',
                'stores.storeName as store_name'
            );
        }])
        ->join('stores', 'stores.id', '=', 'stock_adjustments.store_id')
        ->select(
            'stock_adjustments.*',
            'stores.storeName as store_name'
        )
        ->where('stock_adjustments.store_id', '=', '1')
        ->orderBy('stock_adjustments.created_at', 'desc')
        ->get();

        return $stockAdjustment;
    }

    public function otherStoresAdjustments()
    {
        $user = Auth::user();
    
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    
        $stockAdjustment = stockAdjustment::select()
            ->with(['stockAdjustmentDetail' => function ($query) use ($user) {
                $query->join('products', 'stock_adjustment_details.product_id', '=', 'products.id')
                    ->join('stores', 'stores.id', '=', 'stock_adjustment_details.store_id')
                    ->join('multi_store_mappings', 'stock_adjustment_details.store_id', '=', 'multi_store_mappings.store_id') // Join with MultiStoreMapping
                    ->where('multi_store_mappings.user_id', $user->id) // Filter by authenticated user
                    ->select(
                        'stock_adjustment_details.*',
                        'products.name as product_name',
                        'stores.storeName as store_name'
                    );
            }])
            ->join('stores', 'stores.id', '=', 'stock_adjustments.store_id')
            ->join('multi_store_mappings', 'stock_adjustments.store_id', '=', 'multi_store_mappings.store_id') // Join with MultiStoreMapping
            ->where('multi_store_mappings.user_id', $user->id) // Filter by authenticated user
            ->select(
                'stock_adjustments.*',
                'stores.storeName as store_name',
                'stores.function'
            )
            ->orderBy('stock_adjustments.created_at', 'desc')
            ->get();
    
        return response()->json($stockAdjustment);
    }
    

    public function unapprovedAdjustments()
    {
       $unapprovedAdjustments = stockAdjustment::where('isApproved', '=', 'No')
       ->orderBy('adjustmentsCode')
       ->get();

       return $unapprovedAdjustments;
    }

    // GET UNIQUE NUMBER
    public function stockAdjustmentId()
    {
        $record = stockAdjustment::select('id')
        ->orderBy('created_at','desc')
        // ->withTrashed()
        ->first();

        $id = $record ? $record->id : '0';   

        return $id + 1;
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function lastAdjustedItem()
    {
        $lastAdjustedItem = stockAdjustment::select()
        ->Limit(1)
        ->orderByDesc('created_at')
        ->get();
        
        return $lastAdjustedItem;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    // {
    //     return stockAdjustment::create($request->all());
    // }

    public function store(Request $request)
    {
        // Begin transaction to ensure data consistency
        DB::beginTransaction();

        try {
            $userId = Auth::user()->id;

            $storeUser = DB::table('store_users')->where('user_id', $userId)->first();

            if (!$storeUser) {
                return response()->json([
                    'error' => 'User does not have a store associated.'
                ], 400);
            }

            $storeId = $storeUser->store_id;

            $stockAdjustment = StockAdjustment::create([
                'issueStoreName' => $request->input('issueStoreName'),
                'user_id' => $userId, 
                'adjustmentsCode' => null,
                'store_id' => $storeId, 
                'reason' => $request->input('reason'),
                'comment' => $request->input('comment'),
                'adjustdBy' => $request->input('adjustdBy'),
                'isApproved' => $request->input('isApproved'),
            ]);

            // Generate adjustmentsCode dynamically: current date (YYYYMMDD) + requisition_id
            $currentDate = Carbon::now()->format('Ymd'); // e.g., "20240916"
            $adjustmentsCode = $currentDate . $stockAdjustment->id;

            // Update the requisition record with the generated adjustmentsCode
            $stockAdjustment->update([
                'adjustmentsCode' => $adjustmentsCode,
            ]);

            // Create the associated adjustmentDetail records
            foreach ($request->input('adjustmentDetail') as $detail) {
                $adjustmentDetail = new stockAdjustmentDetail([
                    'stock_adjustments_id' => $stockAdjustment->id, // Link adjustmentDetail to the requisition
                    'product_id' => $detail['product_id'],
                    'oldStock' => $detail['oldStock'],
                    'newStock' => $detail['newStock'],
                    'dept_id' => $detail['dept_id'],
                    'store_id' => $detail['store_id'],
                    'userName' => $detail['userName'],
                    'client' => $detail['client'],
                ]);

                $adjustmentDetail->save();
            

                // Update stocked_items table (Decrease stock based on issued quantity)
                DB::table('stocked_items')
                ->where('id', $detail['stocked_items_id'])
                ->where('store_id', $detail['store_id'])
                ->update(['stock' => $detail['newStock']]); // Update the stock with the new value
            }

            // Commit the transaction
            DB::commit();

            return response()->json([
                'message' => 'Stock Adjustment created successfully',
                'adjustment' => $stockAdjustment,
                'adjustmentDetail' => $stockAdjustment->adjustmentDetail
            ], 201);

        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();

            return response()->json([
                'error' => 'Failed to create Requisition: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\stockAdjustment  $stockAdjustment
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return stockAdjustment::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\stockAdjustment  $stockAdjustment
     * @return \Illuminate\Http\Response
     */
    public function edit(stockAdjustment $stockAdjustment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\stockAdjustment  $stockAdjustment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $stockAdjustment = stockAdjustment::findOrFail($id);
        $stockAdjustment->update($request->all()); 
        return $stockAdjustment;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\stockAdjustment  $stockAdjustment
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $stockAdjustment = stockAdjustment::findOrFail($id);
        $stockAdjustment->delete();

        return 204;
       }
}