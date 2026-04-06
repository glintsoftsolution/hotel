<?php

namespace App\Http\Controllers;

use App\stockAdjustmentWarehouse;
use App\stockAdjustmentWarehouseDetail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StockAdjustmentWarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $stockAdjustment = stockAdjustmentWarehouse::with('stockAdjustmentWarehouseDetail.product')
        ->orderBy('created_at', 'desc')
        ->get();

        return $stockAdjustmentWarehouse;
    }

    public function warehouseAdjustmentsDetail()
    {
        $stockAdjustmentWarehouse = stockAdjustmentWarehouse::select()
        ->with(['stockAdjustmentWarehouseDetail'  => function ($query) {
            $query->join('products', 'stock_adjustment_warehouse_details.product_id', '=', 'products.id')
            ->join('stores', 'stores.id', '=', 'stock_adjustment_warehouse_details.store_id')
            ->select(
                'stock_adjustment_warehouse_details.*',
                'products.name as product_name',
                'stores.storeName as store_name'
            );
        }])
        ->join('stores', 'stores.id', '=', 'stock_adjustment_warehouses.store_id')
        ->select(
            'stock_adjustment_warehouses.*',
            'stores.storeName as store_name',
            'stores.function',
        )
        // ->where('stock_adjustments.store_id', '=', '1')
        ->orderBy('stock_adjustment_warehouses.created_at', 'desc')
        ->get();

        return $stockAdjustmentWarehouse;
    }

    public function warehouseAdjustmentsDetailByStore($storeId = null)
    {
        $query = stockAdjustmentWarehouse::select()
            ->with(['stockAdjustmentWarehouseDetail' => function ($query) {
                $query->join('products', 'stock_adjustment_warehouse_details.product_id', '=', 'products.id')
                    ->join('stores', 'stores.id', '=', 'stock_adjustment_warehouse_details.store_id')
                    ->select(
                        'stock_adjustment_warehouse_details.*',
                        'products.name as product_name',
                        'stores.storeName as store_name'
                    );
            }])
            ->join('stores', 'stores.id', '=', 'stock_adjustment_warehouses.store_id')
            ->select(
                'stock_adjustment_warehouses.*',
                'stores.storeName as store_name',
                'stores.function',
            )
            ->orderBy('stock_adjustment_warehouses.created_at', 'desc');

        // Add store filter if storeId is provided
        if ($storeId !== null) {
            $query->where('stock_adjustment_warehouses.store_id', '=', $storeId);
        }

        $stockAdjustmentWarehouse = $query->get();

        return $stockAdjustmentWarehouse;
    }

    // Controller method
    public function warehouseAdjustmentsDetailByStoreId(Request $request, $storeId)
    {
        $startDate = $request->query('start_date'); // GET parameters
        $endDate = $request->query('end_date');

        $query = StockAdjustmentWarehouse::with(['stockAdjustmentWarehouseDetail' => function ($query) {
            $query->join('products', 'stock_adjustment_warehouse_details.product_id', '=', 'products.id')
                ->join('stores', 'stores.id', '=', 'stock_adjustment_warehouse_details.store_id')
                ->select(
                    'stock_adjustment_warehouse_details.*',
                    'products.name as product_name',
                    'stores.storeName as store_name'
                );
        }])
        ->join('stores', 'stores.id', '=', 'stock_adjustment_warehouses.store_id')
        ->select(
            'stock_adjustment_warehouses.*',
            'stores.storeName as store_name',
            'stores.function'
        )
        ->where('stock_adjustment_warehouses.store_id', $storeId)
        ->orderBy('stock_adjustment_warehouses.created_at', 'desc');

        if ($startDate && $endDate) {
            $query->whereBetween('stock_adjustment_warehouses.created_at', [$startDate, $endDate]);
        }

        return $query->get();
    }

    // public function otherStoresAdjustments()
    // {
    //     $stockAdjustmentWarehouse = stockAdjustmentWarehouse::select()
    //     ->with(['stockAdjustmentWarehouseDetail'  => function ($query) {
    //         $query->join('products', 'stock_adjustment_details.product_id', '=', 'products.id')
    //         ->join('stores', 'stores.id', '=', 'stock_adjustment_details.store_id')
    //         ->select(
    //             'stock_adjustment_details.*',
    //             'products.name as product_name',
    //             'stores.storeName as store_name'
    //         );
    //     }])
    //     ->join('stores', 'stores.id', '=', 'stock_adjustments.store_id')
    //     ->select(
    //         'stock_adjustments.*',
    //         'stores.storeName as store_name'
    //     )
    //     ->where('stock_adjustments.store_id', '!=', '1')
    //     ->orderBy('stock_adjustments.created_at', 'desc')
    //     ->get();

    //     return $stockAdjustmentWarehouse;
    // }

    public function unapprovedWarehouseAdjustments()
    {
       $unapprovedAdjustments = stockAdjustmentWarehouse::where('isApproved', '=', 'No')
       ->orderBy('adjustmentsCode')
       ->get();

       return $unapprovedAdjustments;
    }

    // GET UNIQUE NUMBER
    public function stockAdjustmentWarehouseId()
    {
        $record = stockAdjustmentWarehouse::select('id')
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
        $lastAdjustedItem = stockAdjustmentWarehouse::select()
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
    //     return stockAdjustmentWarehouse::create($request->all());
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
    
            $stockAdjustmentWarehouse = stockAdjustmentWarehouse::create([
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
            $currentDate = Carbon::now()->format('Ymd'); 
            $adjustmentsCode = $currentDate . $stockAdjustmentWarehouse->id;
    
            // Update the requisition record with the generated adjustmentsCode
            $stockAdjustmentWarehouse->update([
                'adjustmentsCode' => $adjustmentsCode,
            ]);
    
            // Create the associated adjustmentDetail records
            foreach ($request->input('adjustmentDetail') as $detail) {
                $adjustmentDetail = new stockAdjustmentWarehouseDetail([
                    'stock_adjustment_warehouses_id' => $stockAdjustmentWarehouse->id, // Link adjustmentDetail to the requisition
                    'product_id' => $detail['product_id'],
                    'oldStock' => $detail['oldStock'],
                    'newStock' => $detail['newStock'],
                    'dept_id' => $detail['dept_id'],
                    'store_id' => $detail['store_id'],
                    'userName' => $detail['userName'],
                    'client' => $detail['client'],
                ]);
                
                $adjustmentDetail->save();
                
                // Update warehouse_stocked_items table (Decrease stock based on issued quantity)
                DB::table('warehouse_stocked_items')
                    ->where('id', $detail['warehouse_stocked_items_id'])
                    ->where('store_id', $detail['store_id'])
                    ->update(['stock' => $detail['newStock']]); // Update the stock with the new value
            }
    
            // Commit the transaction
            DB::commit();
    
            return response()->json([
                'message' => 'Stock Adjustment Warehouse created successfully',
                'Adjustment' => $stockAdjustmentWarehouse,
                'AdjustmentDetail' => $stockAdjustmentWarehouse->adjustmentDetail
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
     * @param  \App\stockAdjustmentWarehouse  $stockAdjustmentWarehouse
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return stockAdjustmentWarehouse::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\stockAdjustmentWarehouse  $stockAdjustmentWarehouse
     * @return \Illuminate\Http\Response
     */
    public function edit(stockAdjustmentWarehouse $stockAdjustmentWarehouse)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\stockAdjustmentWarehouse  $stockAdjustmentWarehouse
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $stockAdjustmentWarehouse = stockAdjustmentWarehouse::findOrFail($id);
        $stockAdjustmentWarehouse->update($request->all()); 
        return $stockAdjustmentWarehouse;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\stockAdjustmentWarehouse  $stockAdjustmentWarehouse
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $stockAdjustmentWarehouse = stockAdjustmentWarehouse::findOrFail($id);
        $stockAdjustmentWarehouse->delete();

        return 204;
       }
}