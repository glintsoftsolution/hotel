<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\multiStoreMapping;
use Carbon\Carbon;
use App\store;

class StoreController extends Controller
{
    public function index()
    {
        return store::All();
    }

    public function userWareHouseStore()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }

        $stores = Store::select()
            ->join('multi_store_mappings', 'stores.id', '=', 'multi_store_mappings.store_id') // Join with MultiStoreMapping
            ->where('multi_store_mappings.user_id', $user->id) // Filter by authenticated user
            ->where('stores.function', '=', 'mainStore') // Filter by store function
            ->select('stores.id', 'stores.storeName', 'stores.function') // Select relevant columns
            ->get();

        return response()->json($stores);
    }

    public function userPointOfSaleStore()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }

        $stores = Store::select()
            ->join('multi_store_mappings', 'stores.id', '=', 'multi_store_mappings.store_id') // Join with MultiStoreMapping
            ->where('multi_store_mappings.user_id', $user->id) // Filter by authenticated user
            ->whereIn('stores.function', ['pos', 'morgue'])
            ->select('stores.id', 'stores.storeName', 'stores.function') // Select relevant columns
            ->get();

        return response()->json($stores);
    }


    public function issueStores()
    {
        $store = Store::select()
        ->where('function', '=', 'mainStore')
        ->get();
        
        return $store;
    }

    public function requisitionStores()
    {
        $store = Store::select()
        ->where('function', '!=', 'mainStore')
        ->get();
        
        return $store;
    }

    public function pointOfSalesStores()
    {
        $user = Auth::user();
    
        if ($user) {
            $stores = MultiStoreMapping::where('user_id', $user->id)
                ->join('stores', 'multi_store_mappings.store_id', '=', 'stores.id')
                ->select('stores.id', 'stores.storeName', 'stores.function')
                ->whereIn('stores.function', ['pos', 'morgue'])
                ->get();
    
            return response()->json($stores);
        }
    
        return response()->json(['error' => 'User not authenticated'], 401);
    }

    public function warehouseStores()
    {
        $user = Auth::user();

        if ($user) {
            $stores = MultiStoreMapping::where('user_id', $user->id)
                ->join('stores', 'multi_store_mappings.store_id', '=', 'stores.id')
                ->select('stores.id', 'stores.storeName', 'stores.function')
                ->where('stores.function', 'mainStore')
                ->get();

            return response()->json($stores);
        }

        return response()->json(['error' => 'User not authenticated'], 401);
    }


    public function pendingRequisition()
    {
        $pendingRequisitions = Store::whereHas('requisition', function($query) {
            $query->where('isApproved', 'No')
                  ->where('type', 'Requisition')
                  ->where('status', 'pending');
        })
        ->with([
            'requisition' => function($query) {
                $query->where('isApproved', 'No')
                      ->where('type', 'Requisition')
                      ->where('status', 'pending')
                      ->with(['requisitionDetail' => function($query) {
                          $query->with('product');
                      }]);
            }
        ])
        ->get();
    
        return $pendingRequisitions;
    }
   
    public function pendingIssue()
    {
        $pendingRequisitions = Store::whereHas('requisition', function($query) {
            $query->where('isApproved', 'Yes')
                  ->where('type', 'Requisition')
                  ->where('status', 'pending');
        })
        ->with([
            'requisition' => function($query) {
                $query->where('isApproved', 'Yes')
                      ->where('type', 'Requisition')
                      ->where('status', 'pending')
                    //   ->with(['requisitionApproval'])
                      ->with(['requisitionDetail' => function($query) {
                          $query->with('product')
                                ->with(['requisitionApproval' => function($query) {
                                    $query->select('requisition_detail_id', 'approved_by', 'approvedQuantity');
                                }]);
                      }]);
            }
        ])
        ->get();
    
        // Adding approvedQuantity to requisitionDetail
        $pendingRequisitions->each(function ($store) {
            $store->requisition->each(function ($requisition) {
                $requisition->requisitionDetail->each(function ($detail) {
                    $detail->approvedQuantity = $detail->requisitionApproval->approvedQuantity ?? null;
                });
            });
        });
    
        return $pendingRequisitions;
    }

    public function reverseIssue()
    {
        $pendingRequisitions = Store::whereHas('requisition', function($query) {
            $query->where('isApproved', 'Yes')
                  ->where('type', 'Requisition')
                  ->where('status', 'completed');
        })
        ->with([
            'requisition' => function($query) {
                $query->where('isApproved', 'Yes')
                      ->where('type', 'Requisition')
                      ->where('status', 'completed')
                    //   ->with(['requisitionApproval'])
                      ->with(['requisitionDetail' => function($query) {
                          $query->with('product')
                                ->with(['requisitionApproval' => function($query) {
                                    $query->select('requisition_detail_id', 'approved_by', 'approvedQuantity');
                                }]);
                      }]);
            }
        ])
        ->get();
    
        // Adding approvedQuantity to requisitionDetail
        $pendingRequisitions->each(function ($store) {
            $store->requisition->each(function ($requisition) {
                $requisition->requisitionDetail->each(function ($detail) {
                    $detail->approvedQuantity = $detail->requisitionApproval->approvedQuantity ?? null;
                });
            });
        });
    
        return $pendingRequisitions;
    }

    // PURCHASE ORDER
    public function pendingPurchaceOrderApprove()
    {
        $pendingPurchaceOrder = Store::whereHas('purchaseOrder', function($query) {
            $query->where('isApproved', 'No');
                //   ->where('type', 'Requisition')
                //   ->where('status', 'pending');
        })
        ->with([
            'purchaseOrder' => function($query) {
                $query->where('isApproved', 'No')
                    //   ->where('type', 'Requisition')
                    //   ->where('status', 'pending')
                      ->with(['purchaseOrderDetail' => function($query) {
                        $query->join('products', 'purchase_order_details.product_id', '=', 'products.id')
                        ->select(
                            'purchase_order_details.*', // Select all fields from requisition_details
                            'products.id as product_id',
                            'products.name as product_name',
                        );
                      }]);
            }
        ])
        ->get();
    
        return $pendingPurchaceOrder;
    }
   
    public function PendingReceivePurchaseOrder()
    {
        $pendingPurchaseOrder = Store::whereHas('purchaseOrder', function ($query) {
            $query->where('isApproved', 'Yes')
                  ->where('status', 'pending');
        })
        ->with([
            'purchaseOrder' => function ($query) {
                $query->where('isApproved', 'Yes')
                      ->where('status', 'pending')
                      ->with(['purchaseOrderApproval' => function ($query) {
                          $query->join('products', 'purchase_order_approvals.product_id', '=', 'products.id')
                                ->select(
                                    'purchase_order_approvals.*',
                                    'products.id as product_id',
                                    'products.name as product_name'
                                );
                      }]);
            }
        ])
        ->get();
    
        return $pendingPurchaseOrder;
    }
    

    
    public function activeStores()
    {
        $store = Store::select()
        ->where('status', '=', 'Active')
        ->get();
        
        return $store;
    }

    public function inactiveStores()
    {
        $store = Store::select()
        ->where('status', '=', 'Inactive')
        ->get();
        
        return $store;
    }

    public function getStoreId()
    {
        $record = Store::select('id')
        ->orderBy('id','desc')
        // ->withTrashed()
        ->first();

        $id = $record ? $record->id : '0';   

        return $id + 1;
    }


    // public function storesId(Request $request) 
    // {
    //     $stores = store::whereIn('id', $request->stores)->get();

    //     return Response::json($stores);
    // }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function lastStoreCreated()
    {
        $lastStoreCreated = Store::select()
        ->Limit(1)
        ->orderByDesc('created_at')
        ->get();
        
        return $lastStoreCreated;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return Store::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\store  $store
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return Store::findOrFail($id);
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\store  $store
     * @return \Illuminate\Http\Response
     */
    public function edit(store $store)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\store  $store
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $store = Store::findOrFail($id);
        $store->update($request->all()); 
        return $store;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\store  $store
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $store = Store::findOrFail($id);
        $store->delete();

        return 204;
    }

// SOFT DELETE
public function softDelete($id){

    $softDelete = Store::destroy($id);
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
    $softDeleted = Store::onlyTrashed()->get();

    $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
    return response($response);
}


// RESTORE SOFT DELETED ITEMS
public function restore($id){

    $restore = Store::onlyTrashed()->find($id);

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
    $deleteSoftDeletedPermanent = Store::onlyTrashed()->find($id);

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
