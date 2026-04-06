<?php

namespace App\Http\Controllers;

use App\stockedItem;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class StockedItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return stockedItem::All();
    }

    // public function stockLevelByStore() {
    //     $stockLevelByStore = stockedItem::leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
    //         ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
    //         ->select('stocked_items.stock as store_stock', 'stores.name as store_name', 'products.*')
    //         ->get();
    
    //     return $stockLevelByStore;
    // }
    
    public function selectAllStockedItems()
    {
        $user = Auth::user();
    
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    
        $stockedItems = stockedItem::select()
            ->leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
            ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
            ->join('multi_store_mappings', 'stocked_items.store_id', '=', 'multi_store_mappings.store_id') // Join with MultiStoreMapping
            ->where('multi_store_mappings.user_id', $user->id) // Filter by authenticated user
            ->select(
                'stocked_items.id as id',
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
                'stocked_items.stock',
                'stores.storeName'
            )
            ->orderBy('products.name', 'asc')
            ->whereNull('stocked_items.deleted_at')    
            ->get();
    
        return response()->json($stockedItems);
    }
    

    public function unfinishedStock()
    {
        $user = Auth::user();
    
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    
        $stockedItems = stockedItem::select()
            ->leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
            ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
            ->join('multi_store_mappings', 'stocked_items.store_id', '=', 'multi_store_mappings.store_id') // Join with MultiStoreMapping
            ->where('multi_store_mappings.user_id', $user->id) // Filter by authenticated user
            ->where('stocked_items.stock', '>', 0) // Filter for unfinished stock
            ->select(
                'stocked_items.id as id',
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
                'stocked_items.stock',
                'stores.storeName'
            )
            ->orderBy('products.name', 'asc')
            ->whereNull('stocked_items.deleted_at')    
            ->get();
    
        return response()->json($stockedItems);
    }
    

    public function finishedStock()
    {
        $user = Auth::user();
    
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    
        $stockedItems = stockedItem::select()
            ->leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
            ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
            ->join('multi_store_mappings', 'stocked_items.store_id', '=', 'multi_store_mappings.store_id') // Join with MultiStoreMapping
            ->where('multi_store_mappings.user_id', $user->id) // Filter by authenticated user
            ->where('stocked_items.stock', '=', 0) // Filter for finished stock
            ->select(
                'stocked_items.id as id',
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
                'stocked_items.stock',
                'stores.storeName'
            )
            ->orderBy('products.name', 'asc')
            ->whereNull('stocked_items.deleted_at')    
            ->get();
    
        return response()->json($stockedItems);
    }
    

    // START POINT OF SALE
    public function getPosProducts(Request $request)
    {
        $user = Auth::user();
        $storeId = $request->input('store_id'); // Get store_id from the request
    
        // Ensure the user is authenticated
        if ($user) {
            $stockedItem = stockedItem::leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
                ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
                ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
                ->leftJoin('service_places', 'products.service_places_id', '=', 'service_places.id') // Join with service_places table
                ->where('stores.function', 'pos') // Ensure store function is 'pos'
                ->where('store_users.user_id', $user->id)
                ->whereNull('products.deleted_at')
                ->select(
                    'stocked_items.id as id',
                    'products.id as product_id',
                    'products.name',
                    'service_places.name as type', // Select service_places.name as type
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
                    'products.stocked',
                    'products.expiryDate',
                    'products.sellingPriceEdit',
                    'products.created_at',
                    'products.updated_at',
                    'products.date',
                    'stocked_items.stock',
                    'store_users.user_id',
                    'store_users.role',
                    'stores.storeName'
                )       
                ->orderBy('products.name', 'asc')     
                ->whereNull('stocked_items.deleted_at')    
                ->get();
        
            // Return or use the products as needed
            return $stockedItem;
        } else {
            // Handle the case where the user is not authenticated
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }

    public function getPoolProducts()
    {
        $user = Auth::user();

        // Ensure the user is authenticated
        if ($user) {
            $stockedItem = stockedItem::leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
                ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
                ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
                ->leftJoin('service_places', 'products.service_places_id', '=', 'service_places.id') // Join with service_places table
                ->where('stores.function', 'pos') // Ensure store function is 'pos'
                // ->where('store_users.user_id', $user->id)
                ->where('stores.storeName', 'Pool') // ✅ Only fetch from store named "Pool"
                ->whereNull('products.deleted_at')
                ->select(
                    'stocked_items.id as id',
                    'products.id as product_id',
                    'products.name',
                    'service_places.name as type', // Select service_places.name as type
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
                    'products.stocked',
                    'products.expiryDate',
                    'products.sellingPriceEdit',
                    'products.created_at',
                    'products.updated_at',
                    'products.date',
                    'stocked_items.stock',
                    'store_users.user_id',
                    'store_users.role',
                    'stores.storeName'
                )       
                ->orderBy('products.name', 'asc')     
                ->whereNull('stocked_items.deleted_at')    
                ->get();
        
            return $stockedItem;
        } else {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }

    
    public function pharmacyPagination()
    {
        $user = Auth::user();
    
        if ($user) {
            $stockedItem = stockedItem::leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
                ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
                ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
                ->leftJoin('service_places', 'products.service_places_id', '=', 'service_places.id') // Join with service_places on product type
                ->where('stores.function', 'pos') // Ensure store function is 'pharmacy'
                ->where('store_users.user_id', $user->id)
                ->select(
                    'stocked_items.id as id',
                    'products.id as product_id',
                    'products.name',
                    'service_places.name as type', // Select the name from service_places as type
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
                    'products.stocked',
                    'products.expiryDate',
                    'products.sellingPriceEdit',
                    'products.created_at',
                    'products.updated_at',
                    'products.date',
                    'stocked_items.stock',
                    'store_users.user_id',
                    'store_users.role',
                    'stores.storeName'
                )
                ->orderBy('products.name', 'asc')
                ->whereNull('stocked_items.deleted_at')    
                ->paginate(19);
    
            return $stockedItem;
        } else {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }
    
    public function containFilter($parameter)
    {
        // Get the authenticated user
        $user = Auth::user();
    
        // Ensure the user is authenticated
        if ($user) {
            $stockedItem = stockedItem::leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
                ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
                ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
                ->leftJoin('service_places', 'products.service_places_id', '=', 'service_places.id') // Join with service_places table
                ->where('store_users.user_id', $user->id)
                ->where('stores.function', 'pos') // Ensure store function is 'pos'
                ->where('products.name', 'like', '%' . $parameter . '%')
                ->whereNull('products.deleted_at')
                ->select(
                    'stocked_items.id as id',
                    'products.id as product_id',
                    'products.name',
                    'service_places.name as type', // Select service_places.name as type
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
                    'products.stocked',
                    'products.expiryDate',
                    'products.sellingPriceEdit',
                    'products.created_at',
                    'products.updated_at',
                    'products.date',
                    'stocked_items.stock',
                    'store_users.user_id',
                    'store_users.role',
                    'stores.storeName'
                )
                ->orderBy('products.name', 'asc')
                ->whereNull('stocked_items.deleted_at')    
                ->get();
    
            // Return the filtered products
            return $stockedItem;
        } else {
            // Handle the case where the user is not authenticated
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }
    
    /////////////////////////////////////////////////////
    

    // Issue Store Products
    public function issueStoreProducts(Request $request, $storeId)
    {
        $user = Auth::user();

        if ($user) {
            // Retrieve store_id from the request
            // $storeId = $request->input('store_id'); // Default to 1 if not provided

            $stockedItem = stockedItem::leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
            ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
            ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
            ->leftJoin('warehouse_stocked_items', function ($join) use ($storeId) {
                $join->on('stocked_items.product_id', '=', 'warehouse_stocked_items.product_id')
                     ->where('warehouse_stocked_items.store_id', '=', $storeId);
            })
            ->leftJoin('service_places', 'products.service_places_id', '=', 'service_places.id') // Join with service_places
            ->where('stores.function', 'pos')
            ->where('store_users.user_id', $user->id)
                ->select(
                    'stocked_items.id as id',
                    'products.id as product_id',
                    'products.name',
                    'service_places.name as type', // Select service_places.name as type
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
                    'stocked_items.stock',
                    'warehouse_stocked_items.id as warehouse_product_id', // Select warehouse stock
                    'warehouse_stocked_items.stock as warehouse_stock', // Select warehouse stock
                    'store_users.user_id',
                    'store_users.role',
                    'stores.storeName'
                )
                ->orderBy('products.name', 'asc')
                ->get();

                // dd($stockedItem->get());

            // Return or use the products as needed
            return $stockedItem;
        } else {
            // Handle the case where the user is not authenticated
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }
    
    public function issueStorePagination(Request $request, $storeId)
    {
        $user = Auth::user();
    
        if ($user) {
            // Join and query with service_places
            $stockedItem = stockedItem::leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
                ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
                ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
                ->leftJoin('warehouse_stocked_items', function ($join) use ($storeId) {
                    $join->on('stocked_items.product_id', '=', 'warehouse_stocked_items.product_id')
                         ->where('warehouse_stocked_items.store_id', '=', $storeId);
                })
                ->leftJoin('service_places', 'products.service_places_id', '=', 'service_places.id') // Add this line to join with service_places
                ->where('stores.function', 'pos')
                ->where('store_users.user_id', $user->id)
                ->select(
                    'stocked_items.id as id',
                    'products.id as product_id',
                    'products.name',
                    'service_places.name as type', // Select service_places.name as type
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
                    'stocked_items.stock',
                    'warehouse_stocked_items.id as warehouse_product_id', // Select warehouse stock
                    'warehouse_stocked_items.stock as warehouse_stock', // Select warehouse stock
                    'store_users.user_id',
                    'store_users.role',
                    'stores.storeName'
                )
                ->orderBy('products.name', 'asc')
                ->paginate(5);
    
            return $stockedItem;
        } else {
            // Handle the case where the user is not authenticated
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }
    
    public function issueStoreContainFilter(Request $request, $storeId, $parameter)
    {
        $user = Auth::user();
    
        if ($user) {
            $query = stockedItem::leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
                ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
                ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
                ->leftJoin('warehouse_stocked_items', function ($join) use ($storeId) {
                    $join->on('stocked_items.product_id', '=', 'warehouse_stocked_items.product_id')
                        ->where('warehouse_stocked_items.store_id', '=', $storeId);
                })
                ->leftJoin('service_places', 'products.service_places_id', '=', 'service_places.id') // Join with service_places
                ->where('stores.function', 'pos')
                ->where('store_users.user_id', $user->id)
                ->whereNull('products.deleted_at')
                ->select(
                    'stocked_items.id as id',
                    'products.id as product_id',
                    'products.name',
                    'service_places.name as type', // Select service_places name as type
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
                    'stocked_items.stock',
                    'warehouse_stocked_items.id as warehouse_product_id', 
                    'warehouse_stocked_items.stock as warehouse_stock', 
                    'store_users.user_id',
                    'store_users.role',
                    'stores.storeName'
                )
                ->orderBy('products.name', 'asc');
    
            // Apply the search filter
            if (!empty($parameter)) {
                $query->where('products.name', 'like', '%' . $parameter . '%');
            }
    
            // Check if search parameter is present to bypass pagination
            if (!empty($parameter)) {
                $stockedItem = $query->get(); // Return all results without pagination
            } else {
                $stockedItem = $query->paginate(3); // Paginate results
            }
    
            return $stockedItem;
        } else {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }
    

    // END POINT OF SALE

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
        return stockedItem::create($request->all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function initiateStock(Request $request)
    {
        return stockedItem::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\stockedItem  $stockedItem
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return stockedItem::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\stockedItem  $stockedItem
     * @return \Illuminate\Http\Response
     */
    public function edit(stockedItem $stockedItem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\stockedItem  $stockedItem
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $stockedItem = stockedItem::findOrFail($id);
        $stockedItem->update($request->all()); 
        return $stockedItem;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\stockedItem  $stockedItem
     * @return \Illuminate\Http\Response
     */

    // public function delete(Request $request, $id){
    //     $stockedItem = stockedItem::findOrFail($id);
    //     $stockedItem->delete();

    //     return 204;
    //    }

        // SOFT DELETE stockedItemSoftDelete

    public function softDelete($id){

        $softDelete = stockedItem::destroy($id);
        if ($softDelete) {
            $response = $this->successfulMessage(200, 'Archived Successfully', true,0, $softDelete);
        } else {

            $response = $this->notFoundMessage();
        }
        return response($response);
    }

    //    GET SOFT DELETED ITEMS
    // public function softDeleted()
    // {
    //     $softDeleted = stockedItem::onlyTrashed()->get();

    //     $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
    //     return response($response);
    // }

    public function softDeleted()
    {
        $softDeleted = stockedItem::onlyTrashed()
            ->with(['product', 'store']) // eager load relationships
            ->get()
            ->groupBy('store.store_name'); // group by store name (assuming your Store model has store_name)

        $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
        return response($response);
    }



    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = stockedItem::onlyTrashed()->find($id);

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
        $deleteSoftDeletedPermanent = stockedItem::onlyTrashed()->find($id);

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

    public function initiateStockReport($store_id = null) {
        $query = DB::table('stocked_items')
            ->leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
            ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
            ->where('stores.function', 'pos'); // Ensure store function is 'warehouse'
    
        // If a store_id is provided, filter the query by that store_id
        if ($store_id) {
            $query->where('stores.id', $store_id);
        }
    
        $stockedItems = $query->select(
            'stocked_items.id as id',
            'stocked_items.initial_stock',
            'products.id as product_id',
            'products.name',
            'products.created_at',
            'products.updated_at',
            'products.date',
            'stocked_items.stock',
            'stores.storeName'
        )
        ->orderBy('products.name', 'asc')
        ->get();
    
        return $stockedItems;
    }

    public function PosStockBalance(Request $request)
    {
    
        // Ensure the user is authenticated
            $query = DB::table('stocked_items')
                ->leftJoin('products', 'stocked_items.product_id', '=', 'products.id')
                ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
                ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
                ->leftJoin('service_places', 'products.service_places_id', '=', 'service_places.id')
                ->where('stores.function', 'pos'); // Ensure store function is 'pharmacy'
                // ->where('store_users.user_id', $user->id);
    
            // Apply store_id filter if provided
            // if ($storeId) {
            //     $query->where('stores.id', $storeId);
            // }
    
            $warehouseStockedItems = $query->select(
                'stocked_items.id as id',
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
                'stocked_items.stock',
                'store_users.user_id',
                'store_users.role',
                'stores.storeName'
            )
            ->orderBy('products.name', 'asc')
            ->whereNull('stocked_items.deleted_at')
            ->get();
    
            // Return or use the products as needed
            return $warehouseStockedItems;
        
    }
}    
