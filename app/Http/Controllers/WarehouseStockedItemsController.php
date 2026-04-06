<?php

namespace App\Http\Controllers;

use App\warehouseStockedItems;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class WarehouseStockedItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $warehouseStockedItems = warehouseStockedItems::select()
        ->leftJoin('products', 'warehouse_stocked_items.product_id', '=', 'products.id')
        ->leftJoin('stores', 'warehouse_stocked_items.store_id', '=', 'stores.id')

        ->select('products.*',
                'warehouse_stocked_items.stock'
        )
        // ->whereNull('warehouse_stocked_items.deleted_at')
        ->get();

        return $warehouseStockedItems;
    }

    // public function warehouseContainFilter($parameter)
    // {
    //     $warehouseStockedItems = warehouseStockedItems::select()
    //     ->leftJoin('products', 'warehouse_stocked_items.product_id', '=', 'products.id')
    //     ->leftJoin('stores', 'warehouse_stocked_items.store_id', '=', 'stores.id')

    //     ->select(
    //         'warehouse_stocked_items.id as id',
    //         'products.id as product_id',
    //         'products.name',
    //         // 'service_places.name as type',
    //         'products.supplier',
    //         'products.category',
    //         'products.preparation',
    //         'products.CpricePack',
    //         'products.CpriceSingle',
    //         'products.SpricePack',
    //         'products.SpriceSingle',
    //         'products.presentation', 
    //         'products.salesPresentation',
    //         'products.qtyPerPresentation',
    //         'products.qtyPerSalesPresentation',
    //         // 'products.quantity', 
    //         'products.leastIssueQty',
    //         // 'products.stock as mainStoreStock',
    //         'products.tempStock',
    //         'products.tempCost',
    //         'products.image',
    //         'products.available', 
    //         'products.miniStockLevel', 
    //         'products.createdBy', 
    //         'products.modified_by', 
    //         'products.batchNumber',
    //         'products.expire',
    //         'products.expiryDate',
    //         'products.sellingPriceEdit',
    //         'products.created_at',
    //         'products.updated_at',
    //         'products.date',
    //         'warehouse_stocked_items.stock'
    //     )
    //     ->where('products.name', 'like', '%' . $parameter . '%')
    //     ->whereNull('products.deleted_at')
    //     ->get();

    //     return $warehouseStockedItems;
    // }
    
    public function allWarehouseStockedItems()
    {
        $user = Auth::user();
    
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    
        $warehouseStockedItems = warehouseStockedItems::select()
            ->leftJoin('products', 'warehouse_stocked_items.product_id', '=', 'products.id')
            ->leftJoin('stores', 'warehouse_stocked_items.store_id', '=', 'stores.id')
            ->join('multi_store_mappings', 'warehouse_stocked_items.store_id', '=', 'multi_store_mappings.store_id') // Join with MultiStoreMapping
            ->where('multi_store_mappings.user_id', $user->id) // Filter by authenticated user
            ->select(
                'warehouse_stocked_items.id as id',
                'products.id as product_id',
                'products.name',
                'products.supplier',
                'products.category',
                'products.preparation',
                'products.CpricePack',
                'products.CpriceSingle',
                'products.SpricePack',
                'products.SpriceSingle',
                'products.presentation', 
                'products.salesPresentation',
                'products.qtyPerPresentation',
                'products.qtyPerSalesPresentation',
                'products.leastIssueQty',
                'products.tempStock',
                'products.tempCost',
                'products.image',
                'products.available', 
                'products.miniStockLevel', 
                'products.createdBy', 
                'products.modified_by', 
                'products.batchNumber',
                'products.expire',
                'products.expiryDate',
                'products.sellingPriceEdit',
                'products.created_at',
                'products.updated_at',
                'products.date',
                'warehouse_stocked_items.stock',
                'stores.storeName'
            )
            ->orderBy('products.name', 'asc')
            ->whereNull('warehouse_stocked_items.deleted_at')
            ->get();
    
        return response()->json($warehouseStockedItems);
    }
    
    public function unfinishedWarehouseStock()
    {
        $user = Auth::user();
    
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    
        $warehouseStockedItems = warehouseStockedItems::select()
            ->leftJoin('products', 'warehouse_stocked_items.product_id', '=', 'products.id')
            ->leftJoin('stores', 'warehouse_stocked_items.store_id', '=', 'stores.id')
            ->join('multi_store_mappings', 'warehouse_stocked_items.store_id', '=', 'multi_store_mappings.store_id') // Join with MultiStoreMapping
            ->where('multi_store_mappings.user_id', $user->id) // Filter by authenticated user
            ->where('warehouse_stocked_items.stock', '>', 0) // Filter for unfinished stock
            ->select(
                'warehouse_stocked_items.id as id',
                'products.id as product_id',
                'products.name',
                'products.supplier',
                'products.category',
                'products.preparation',
                'products.CpricePack',
                'products.CpriceSingle',
                'products.SpricePack',
                'products.SpriceSingle',
                'products.presentation', 
                'products.salesPresentation',
                'products.qtyPerPresentation',
                'products.qtyPerSalesPresentation',
                'products.leastIssueQty',
                'products.tempStock',
                'products.tempCost',
                'products.image',
                'products.available', 
                'products.miniStockLevel', 
                'products.createdBy', 
                'products.modified_by', 
                'products.batchNumber',
                'products.expire',
                'products.expiryDate',
                'products.sellingPriceEdit',
                'products.created_at',
                'products.updated_at',
                'products.date',
                'warehouse_stocked_items.stock',
                'stores.storeName'
            )
            ->orderBy('products.name', 'asc')
            ->whereNull('warehouse_stocked_items.deleted_at')
            ->get();
    
        return response()->json($warehouseStockedItems);
    }
    

    public function finishedWarehouseStock()
    {
        $user = Auth::user();
    
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    
        $warehouseStockedItems = warehouseStockedItems::select()
            ->leftJoin('products', 'warehouse_stocked_items.product_id', '=', 'products.id')
            ->leftJoin('stores', 'warehouse_stocked_items.store_id', '=', 'stores.id')
            ->join('multi_store_mappings', 'warehouse_stocked_items.store_id', '=', 'multi_store_mappings.store_id') // Join with MultiStoreMapping
            ->where('multi_store_mappings.user_id', $user->id) // Filter by authenticated user
            ->where('warehouse_stocked_items.stock', '=', 0) // Filter for finished stock
            ->select(
                'warehouse_stocked_items.id as id',
                'products.id as product_id',
                'products.name',
                'products.supplier',
                'products.category',
                'products.preparation',
                'products.CpricePack',
                'products.CpriceSingle',
                'products.SpricePack',
                'products.SpriceSingle',
                'products.presentation', 
                'products.salesPresentation',
                'products.qtyPerPresentation',
                'products.qtyPerSalesPresentation',
                'products.leastIssueQty',
                'products.tempStock',
                'products.tempCost',
                'products.image',
                'products.available', 
                'products.miniStockLevel', 
                'products.createdBy', 
                'products.modified_by', 
                'products.batchNumber',
                'products.expire',
                'products.expiryDate',
                'products.sellingPriceEdit',
                'products.created_at',
                'products.updated_at',
                'products.date',
                'warehouse_stocked_items.stock',
                'stores.storeName'
            )
            ->orderBy('products.name', 'asc')
            ->whereNull('warehouse_stocked_items.deleted_at')
            ->get();
    
        return response()->json($warehouseStockedItems);
    }
    

    // PRODUCT LIST FOR WAREHOUSE
    public function warehouseProducts(Request $request)
    {
        $user = Auth::user();
        $storeId = $request->input('store_id'); // Get store_id from the request
    
        // Ensure the user is authenticated
        if ($user) {
            $query = DB::table('warehouse_stocked_items')
                ->leftJoin('products', 'warehouse_stocked_items.product_id', '=', 'products.id')
                ->leftJoin('stores', 'warehouse_stocked_items.store_id', '=', 'stores.id')
                ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
                ->leftJoin('service_places', 'products.service_places_id', '=', 'service_places.id')
                ->where('stores.function', 'mainStore') // Ensure store function is 'pharmacy'
                ->where('store_users.user_id', $user->id);
    
            // Apply store_id filter if provided
            if ($storeId) {
                $query->where('stores.id', $storeId);
            }
    
            $warehouseStockedItems = $query->select(
                'warehouse_stocked_items.id as id',
                'products.id as product_id',
                'products.name',
                'service_places.name as type',
                'products.supplier',
                'products.category',
                'products.preparation',
                'products.CpricePack',
                'products.CpriceSingle',
                'products.SpricePack',
                'products.SpriceSingle',
                'products.presentation', 
                'products.salesPresentation',
                'products.qtyPerPresentation',
                'products.qtyPerSalesPresentation',
                // 'products.quantity', 
                'products.leastIssueQty',
                // 'products.stock as mainStoreStock',
                'products.tempStock',
                'products.tempCost',
                'products.image',
                'products.available', 
                'products.miniStockLevel', 
                'products.createdBy', 
                'products.modified_by', 
                'products.batchNumber',
                'products.expire',
                'products.expiryDate',
                'products.sellingPriceEdit',
                'products.created_at',
                'products.updated_at',
                'products.date',
                'warehouse_stocked_items.stock',
                'store_users.user_id',
                'store_users.role',
                'stores.storeName'
            )
            ->orderBy('products.name', 'asc')
            ->whereNull('warehouse_stocked_items.deleted_at')
            ->get();
    
            // Return or use the products as needed
            return $warehouseStockedItems;
        } else {
            // Handle the case where the user is not authenticated
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }
    

    public function warehousePagination(Request $request)
    {
        $user = Auth::user();
        $storeId = $request->input('store_id'); // Get store_id from the request
    
        if ($user) {
            // Start building the query with necessary joins and conditions
            $query = warehouseStockedItems::leftJoin('products', 'warehouse_stocked_items.product_id', '=', 'products.id')
                ->leftJoin('stores', 'warehouse_stocked_items.store_id', '=', 'stores.id')
                ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
                ->leftJoin('service_places', 'products.service_places_id', '=', 'service_places.id')
                ->where('stores.function', 'mainStore') // Ensure the store function is 'mainStore'
                ->where('store_users.user_id', $user->id); // Filter by authenticated user's store
    
            // Apply store_id filter if provided
            if ($storeId) {
                $query->where('stores.id', $storeId);
            }
    
            // Select fields from joined tables
            $warehouseStockedItems = $query->select(
                'warehouse_stocked_items.id as id',
                'products.id as product_id',
                'products.name',
                'service_places.name as type',
                'products.supplier',
                'products.category',
                'products.preparation',
                'products.CpricePack',
                'products.CpriceSingle',
                'products.SpricePack',
                'products.SpriceSingle',
                'products.presentation',
                'products.salesPresentation',
                'products.qtyPerPresentation',
                'products.qtyPerSalesPresentation',
                'products.leastIssueQty',
                'products.tempStock',
                'products.tempCost',
                'products.image',
                'products.available',
                'products.miniStockLevel',
                'products.createdBy',
                'products.modified_by',
                'products.batchNumber',
                'products.expire',
                'products.expiryDate',
                'products.sellingPriceEdit',
                'products.created_at',
                'products.updated_at',
                'products.date',
                'warehouse_stocked_items.stock',
                'store_users.user_id',
                'store_users.role',
                'stores.storeName'
            )
            ->orderBy('products.name', 'asc')     
            ->whereNull('warehouse_stocked_items.deleted_at')    
            ->paginate(12);
    
            return $warehouseStockedItems;
        } else {
            // Handle the case where the user is not authenticated
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }
     

    public function getWarehouseContainFilter(Request $request, $parameter)
    {
        // Get the authenticated user
        $user = Auth::user();
        $storeId = $request->input('store_id'); // Get store_id from the request
    
        // Ensure the user is authenticated
        if ($user) {
            // Start building the query
            $query = warehouseStockedItems::leftJoin('products', 'warehouse_stocked_items.product_id', '=', 'products.id')
                ->leftJoin('stores', 'warehouse_stocked_items.store_id', '=', 'stores.id')
                ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
                ->leftJoin('service_places', 'products.service_places_id', '=', 'service_places.id')
                ->where('store_users.user_id', $user->id)
                ->where('stores.function', 'mainStore') // Ensure store function is 'mainStore'
                ->where('products.name', 'like', '%' . $parameter . '%');    
            // Apply store_id filter if provided
            if ($storeId) {
                $query->where('stores.id', $storeId);
            }
    
            // Select fields from joined tables
            $warehouseStockedItems = $query->select(
                'warehouse_stocked_items.id as id',
                'products.id as product_id',
                'products.name',
                'service_places.name as type',
                'products.supplier',
                'products.category',
                'products.preparation',
                'products.CpricePack',
                'products.CpriceSingle',
                'products.SpricePack',
                'products.SpriceSingle',
                'products.presentation', 
                'products.salesPresentation',
                'products.qtyPerPresentation',
                'products.qtyPerSalesPresentation',
                'products.leastIssueQty',
                'products.tempStock',
                'products.tempCost',
                'products.image',
                'products.available', 
                'products.miniStockLevel', 
                'products.createdBy', 
                'products.modified_by', 
                'products.batchNumber',
                'products.expire',
                'products.expiryDate',
                'products.sellingPriceEdit',
                'products.created_at',
                'products.updated_at',
                'products.date',
                'warehouse_stocked_items.stock',
                'store_users.user_id',
                'store_users.role',
                'stores.storeName'
            )
            ->orderBy('products.name', 'asc')
            ->whereNull('warehouse_stocked_items.deleted_at')
            ->get();
    
            // Return the filtered products
            return $warehouseStockedItems;
        } else {
            // Handle the case where the user is not authenticated
            return response()->json(['error' => 'User not authenticated'], 401);
        }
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
        return warehouseStockedItems::create($request->all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function warehouseInitiateStock(Request $request)
    {
        return warehouseStockedItems::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\warehouseStockedItem  $warehouseStockedItems
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return warehouseStockedItems::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\warehouseStockedItem  $warehouseStockedItems
     * @return \Illuminate\Http\Response
     */
    public function edit(warehouseStockedItem $warehouseStockedItems)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\warehouseStockedItem  $warehouseStockedItems
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $warehouseStockedItems = warehouseStockedItems::findOrFail($id);
        $warehouseStockedItems->update($request->all()); 
        
        return $warehouseStockedItems;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\warehouseStockedItems  $warehouseStockedItems
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $warehouseStockedItems = warehouseStockedItems::findOrFail($id);
        $warehouseStockedItems->delete();

        return 204;
       }
        // SOFT DELETE
    public function softDelete($id){

        $softDelete = warehouseStockedItems::destroy($id);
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
        $softDeleted = warehouseStockedItems::onlyTrashed()->get();

        $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
        return response($response);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = warehouseStockedItems::onlyTrashed()->find($id);

        if (!is_null($restore)) {

            $restore->restore();
            $response = $this->successfulMessage(200, 'Successfully restored', true, $restore->count(), $restore);
        } else {

            return response($response);
        }
        return response($response);
    }

    public function permanentDeleteSoftDeleted($id)
    {
        $deleteSoftDeletedPermanent = warehouseStockedItems::onlyTrashed()->find($id);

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

    public function warehouseInitiateStockReport($store_id = null) {
        $query = DB::table('warehouse_stocked_items')
            ->leftJoin('products', 'warehouse_stocked_items.product_id', '=', 'products.id')
            ->leftJoin('stores', 'warehouse_stocked_items.store_id', '=', 'stores.id')
            ->where('stores.function', 'mainStore'); // Ensure store function is 'warehouse'
    
        // If a store_id is provided, filter the query by that store_id
        if ($store_id) {
            $query->where('stores.id', $store_id);
        }
    
        $warehouseStockedItems = $query->select(
            'warehouse_stocked_items.id as id',
            'warehouse_stocked_items.initial_stock',
            'products.id as product_id',
            'products.name',
            'products.created_at',
            'products.updated_at',
            'products.date',
            'warehouse_stocked_items.stock',
            'stores.storeName'
        )
        ->orderBy('products.name', 'asc')
        ->get();
    
        return $warehouseStockedItems;
    }

    public function warehouseProductsStockBalance(Request $request)
    {
    
        // Ensure the user is authenticated
            $query = DB::table('warehouse_stocked_items')
                ->leftJoin('products', 'warehouse_stocked_items.product_id', '=', 'products.id')
                ->leftJoin('stores', 'warehouse_stocked_items.store_id', '=', 'stores.id')
                ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
                ->leftJoin('service_places', 'products.service_places_id', '=', 'service_places.id')
                ->where('stores.function', 'mainStore'); // Ensure store function is 'pharmacy'
                // ->where('store_users.user_id', $user->id);
    
            // Apply store_id filter if provided
            // if ($storeId) {
            //     $query->where('stores.id', $storeId);
            // }
    
            $warehouseStockedItems = $query->select(
                'warehouse_stocked_items.id as id',
                'products.id as product_id',
                'products.name',
                'service_places.name as type',
                'products.supplier',
                'products.category',
                'products.preparation',
                'products.CpricePack',
                'products.CpriceSingle',
                'products.SpricePack',
                'products.SpriceSingle',
                'products.presentation', 
                'products.salesPresentation',
                'products.qtyPerPresentation',
                'products.qtyPerSalesPresentation',
                // 'products.quantity', 
                'products.leastIssueQty',
                // 'products.stock as mainStoreStock',
                'products.tempStock',
                'products.tempCost',
                'products.image',
                'products.available', 
                'products.miniStockLevel', 
                'products.createdBy', 
                'products.modified_by', 
                'products.batchNumber',
                'products.expire',
                'products.expiryDate',
                'products.sellingPriceEdit',
                'products.created_at',
                'products.updated_at',
                'products.date',
                'warehouse_stocked_items.stock',
                'store_users.user_id',
                'store_users.role',
                'stores.storeName'
            )
            ->orderBy('products.name', 'asc')
            ->whereNull('warehouse_stocked_items.deleted_at')
            ->get();
    
            // Return or use the products as needed
            return $warehouseStockedItems;
        
    }
    
}
