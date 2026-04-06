<?php

namespace App\Http\Controllers;

use App\requisition;
use App\requisitionDetail;
use App\requisitionApproval;
use App\requisitionIssue;
use App\stockedItem;
use App\warehouseStockedItems;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RequisitionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return requisition::All();
    }

    public function findRequisition()
    {
        $user = Auth::user();

            if ($user) {

            $requisition = Requisition::with(['requisitionDetail' => function ($query) {
                $query->join('products', 'requisition_details.product_id', '=', 'products.id')
                // ->join('products', 'requisition_details.product_id', '=', 'products.id')
                ->select(
                    'requisition_details.*', // Select all fields from requisition_details
                    'products.id as product_id',
                    'products.name as product_name',
                    // 'products.stock',
                );
            }])
            ->join('stores', 'requisitions.store_id', '=', 'stores.id')
            ->join('store_users', 'stores.id', '=', 'store_users.store_id')
            ->where('store_users.user_id', $user->id)
            ->where('stores.function', 'pos')
            ->where('requisitions.isApproved', 'No')
            // ->whereDate('requisitions.created_at', Carbon::today())
            ->get();
        
            return $requisition;
        }
    }

    public function findRequisitionById($id)
    {
        $user = Auth::user();

        if ($user) {
            // Start the query
            $query = Requisition::with(['requisitionDetail' => function ($query) {
                $query->join('products', 'requisition_details.product_id', '=', 'products.id')
                    ->select(
                        'requisition_details.*', // Select all fields from requisition_details
                        'products.id as product_id',
                        'products.name as product_name',
                        // 'products.stock'
                    );
            }])
            ->join('stores', 'requisitions.store_id', '=', 'stores.id')
            ->join('store_users', 'stores.id', '=', 'store_users.store_id')
            ->where('store_users.user_id', $user->id)
            ->where('stores.function', 'pos')
            ->where('requisitions.isApproved', 'No');

            // If an ID is provided, use findOrFail to retrieve the specific requisition
            if ($id) {
                $requisition = $query->where('requisitions.id', $id)->firstOrFail();
            } else {
                // Otherwise, get all matching requisitions
                $requisition = $query->get();
            }

            return $requisition;
        }

        return null;
    }


    public function requisitionAndDetail()
    {
        $user = Auth::user();

            if ($user) {

            $requisition = Requisition::with(['requisitionDetail' => function ($query) {
                $query->join('products', 'requisition_details.product_id', '=', 'products.id')
                ->join('stores', 'requisitions.store_id', '=', 'stores.id')
                ->join('store_users', 'stores.id', '=', 'store_users.store_id')
                ->select(
                    'requisition_details.*', // Select all fields from requisition_details
                    'products.id as product_id',
                    'products.name as product_name',
                    // 'products.stock',
                );
            }])
            ->whereDate('created_at', Carbon::today())
            ->get();
        
            return response()->json([
                'requisition' => $requisition
            ]);
        }
    }


    public function getRequisitionId()
    {
        $record = requisition::select('id')
        ->orderBy('id', 'desc')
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
    // public function store(Request $request)
    // {
    //     return requisition::create($request->all());
    // }

    public function initialStock(Request $request)
    {
        // Begin transaction to ensure data consistency
        DB::beginTransaction();

        try {
            // Get the authenticated user's ID
            $userId = Auth::user()->id;

            // Fetch store_id from store_users table based on the authenticated user_id
            $storeUser = DB::table('store_users')->where('user_id', $userId)->first();

            if (!$storeUser) {
                return response()->json([
                    'error' => 'User does not have a store associated.'
                ], 400);
            }

            $storeId = $storeUser->store_id;

            // Create the requisition record with the fetched store_id
            $requisition = Requisition::create([
                'store_id' => $storeId, // Use the fetched store_id
                'issueStoreName' => $request->input('issueStoreName'),
                'user_id' => $userId, // Use the authenticated user's ID
                'requisitionNo' => null,
                'requisitionLine' => $request->input('requisitionLine'),
                'requstedBy' => $request->input('requstedBy'),
                'isApproved' => $request->input('isApproved'),
                'type' => $request->input('type'),
                'status' => $request->input('status'),
                'supplier' => $request->input('supplier'),
                'receivedBy' => $request->input('receivedBy'),
                'requestedDate' => $request->input('requestedDate'),
                'receiveDate' => $request->input('receiveDate'),
                'note' => $request->input('note'),
            ]);

            // Generate requisitionNo dynamically: current date (YYYYMMDD) + requisition_id
            $currentDate = Carbon::now()->format('Ymd'); // e.g., "20240916"
            $requisitionNo = $currentDate . $requisition->id;

            // Update the requisition record with the generated requisitionNo
            $requisition->update([
                'requisitionNo' => $requisitionNo,
            ]);

            // Create the associated stockedItem records
            foreach ($request->input('stockedItem') as $detail) {
                $stockedItem = new stockedItem([
                    'product_id' => $detail['product_id'],
                    'store_id' => $storeId,
                    'initial_stock' => $detail['initial_stock'],
                    'stock' => $detail['stock'],
                    'userName' => $detail['userName'],
                    'client' => $detail['client'],
                    'dept_id' => $detail['dept_id'],
                    // 'date' => $detail['date'],
                ]);
                // $stockedItem->requisition_id = $requisition->id; 
                $stockedItem->save();
            }

            // Commit the transaction
            DB::commit();

            return response()->json([
                'message' => 'Requisition created successfully',
                'requisition' => $requisition,
                'stockedItem' => $requisition->stockedItem
            ], 201);

        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();

            return response()->json([
                'error' => 'Failed to create Requisition: ' . $e->getMessage()
            ], 500);
        }
    }

    public function warehouseInitialStock(Request $request)
    {
        // Begin transaction to ensure data consistency
        DB::beginTransaction();

        try {
            // Get the authenticated user's ID
            $userId = Auth::user()->id;

            // Fetch store_id from store_users table based on the authenticated user_id
            $storeUser = DB::table('store_users')->where('user_id', $userId)->first();

            if (!$storeUser) {
                return response()->json([
                    'error' => 'User does not have a store associated.'
                ], 400);
            }

            $storeId = $storeUser->store_id;

            // Create the requisition record with the fetched store_id
            $requisition = Requisition::create([
                'store_id' => $storeId, // Use the fetched store_id
                'issueStoreName' => $request->input('issueStoreName'),
                'user_id' => $userId, // Use the authenticated user's ID
                'requisitionNo' => null,
                'requisitionLine' => $request->input('requisitionLine'),
                'requstedBy' => $request->input('requstedBy'),
                'isApproved' => $request->input('isApproved'),
                'type' => $request->input('type'),
                'status' => $request->input('status'),
                'supplier' => $request->input('supplier'),
                'receivedBy' => $request->input('receivedBy'),
                'requestedDate' => $request->input('requestedDate'),
                'receiveDate' => $request->input('receiveDate'),
                'note' => $request->input('note'),
            ]);

            // Generate requisitionNo dynamically: current date (YYYYMMDD) + requisition_id
            $currentDate = Carbon::now()->format('Ymd'); // e.g., "20240916"
            $requisitionNo = $currentDate . $requisition->id;

            // Update the requisition record with the generated requisitionNo
            $requisition->update([
                'requisitionNo' => $requisitionNo,
            ]);

            // Create the associated stockedItem records
            foreach ($request->input('warehouseStockedItems') as $detail) {
                $warehouseStockedItems = new warehouseStockedItems([
                    'product_id' => $detail['product_id'],
                    'store_id' => $storeId,
                    'initial_stock' => $detail['initial_stock'],
                    'stock' => $detail['stock'],
                    'userName' => $detail['userName'],
                    'client' => $detail['client'],
                    'dept_id' => $detail['dept_id'],
                    // 'date' => $detail['date'],
                ]);
                // $stockedItem->requisition_id = $requisition->id; 
                $warehouseStockedItems->save();
            }

            // Commit the transaction
            DB::commit();

            return response()->json([
                'message' => 'Requisition created successfully',
                'requisition' => $requisition,
                'warehouseStockedItems' => $requisition->warehouseStockedItems
            ], 201);

        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();

            return response()->json([
                'error' => 'Failed to create Requisition: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkDuplicate(Request $request)
    {
        // Validate the incoming requisitionNo parameter
        $request->validate([
            'requisitionNo' => 'required|string',
        ]);
    
        $userId = auth()->id(); // Get the authenticated user's ID
        $requisitionNo = $request->query('requisitionNo');
    
        // Check if a requisition exists for this user with the given requisitionNo
        $exists = Requisition::where('requisitionNo', $requisitionNo)
            ->where('user_id', $userId)
            ->exists();
    
        if ($exists) {
            // If a duplicate exists, generate a new requisitionNo by incrementing the last one
            $lastRequisition = Requisition::where('user_id', $userId)
                ->latest('id') // Get the latest requisition by this user
                ->first();
    
            // Extract the numeric part of the requisitionNo, increment it, and create a new one
            $numericPart = intval(substr($lastRequisition->requisitionNo, -3)) + 1;
            $newRequisitionNo = substr($requisitionNo, 0, -3) . str_pad($numericPart, 3, '0', STR_PAD_LEFT);
    
            return response()->json([
                'exists' => true,
                'newRequisitionNo' => $newRequisitionNo,
            ]);
        }
    
        // No duplicate found
        return response()->json(['exists' => false]);
    }
    

    public function store(Request $request)
    {
        DB::beginTransaction();
    
        try {
            // Get the authenticated user's ID
            $userId = Auth::user()->id;
    
            // Fetch store_id from store_users table
            $storeUser = DB::table('store_users')->where('user_id', $userId)->first();
    
            if (!$storeUser) {
                return response()->json(['error' => 'User does not have a store associated.'], 400);
            }
    
            $storeId = $storeUser->store_id;
    
            // Check for duplicates using unique criteria (e.g., user_id and requisitionNo)
            $existingRequisition = Requisition::where('user_id', $userId)
                ->where('requisitionNo', $request->input('requisitionNo'))
                ->first();
    
            if ($existingRequisition) {
                return response()->json(['error' => 'Duplicate requisition detected.'], 400);
            }
    
            // Continue with creating the requisition
            $requisition = Requisition::create([
                'store_id' => $storeId,
                'issueStoreName' => $request->input('issueStoreName'),
                'user_id' => $userId,
                'requisitionNo' => null, // Placeholder, will update later
                'requisitionLine' => $request->input('requisitionLine'),
                'requstedBy' => $request->input('requstedBy'),
                'isApproved' => $request->input('isApproved'),
                'type' => $request->input('type'),
                'status' => $request->input('status'),
                'supplier' => $request->input('supplier'),
                'receivedBy' => $request->input('receivedBy'),
                'requestedDate' => $request->input('requestedDate'),
                'receiveDate' => $request->input('receiveDate'),
                'note' => $request->input('note'),
            ]);
    
            // Generate and update requisitionNo
            $currentDate = Carbon::now()->format('Ymd');
            $requisitionNo = $currentDate . $requisition->id;
            $requisition->update(['requisitionNo' => $requisitionNo]);
    
            // Add requisition details
            foreach ($request->input('requisitionDetails') as $detail) {
                $requisitionDetail = new requisitionDetail([
                    'requisition_id' => $detail['requisition_id'],
                    'product_id' => $detail['product_id'],
                    'warehouse_stocked_item_id' => $detail['warehouse_stocked_item_id'],
                    'stocked_item_id' => $detail['stocked_item_id'],
                    'store_id' => $storeId,
                    'warehouse_store_id' => $detail['warehouse_store_id'],
                    'oldStock' => $detail['oldStock'],
                    'quantity' => $detail['quantity'],
                    'dept_id' => $detail['dept_id'],
                    'userName' => $detail['userName'],
                    'client' => $detail['client'],
                    'date' => $detail['date'],
                ]);
                $requisitionDetail->requisition_id = $requisition->id;
                $requisitionDetail->save();
            }
    
            DB::commit();
    
            return response()->json([
                'message' => 'Requisition created successfully',
                'requisition' => $requisition,
            ], 201);
    
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create requisition: ' . $e->getMessage()], 500);
        }
    }
    

    // public function store(Request $request)
    // {
    //     // Begin transaction to ensure data consistency
    //     DB::beginTransaction();

    //     try {
    //         // Get the authenticated user's ID
    //         $userId = Auth::user()->id;

    //         // Fetch store_id from store_users table based on the authenticated user_id
    //         $storeUser = DB::table('store_users')->where('user_id', $userId)->first();

    //         if (!$storeUser) {
    //             return response()->json([
    //                 'error' => 'User does not have a store associated.'
    //             ], 400);
    //         }

    //         $storeId = $storeUser->store_id;

    //         // Create the requisition record with the fetched store_id
    //         $requisition = Requisition::create([
    //             'store_id' => $storeId, // Use the fetched store_id
    //             'issueStoreName' => $request->input('issueStoreName'),
    //             'user_id' => $userId, // Use the authenticated user's ID
    //             'requisitionNo' => null,
    //             'requisitionLine' => $request->input('requisitionLine'),
    //             'requstedBy' => $request->input('requstedBy'),
    //             'isApproved' => $request->input('isApproved'),
    //             'type' => $request->input('type'),
    //             'status' => $request->input('status'),
    //             'supplier' => $request->input('supplier'),
    //             'receivedBy' => $request->input('receivedBy'),
    //             'requestedDate' => $request->input('requestedDate'),
    //             'receiveDate' => $request->input('receiveDate'),
    //             'note' => $request->input('note'),
    //         ]);

    //         // Generate requisitionNo dynamically: current date (YYYYMMDD) + requisition_id
    //         $currentDate = Carbon::now()->format('Ymd'); // e.g., "20240916"
    //         $requisitionNo = $currentDate . $requisition->id;

    //         // Update the requisition record with the generated requisitionNo
    //         $requisition->update([
    //             'requisitionNo' => $requisitionNo,
    //         ]);

    //         // Create the associated requisitionDetail records
    //         foreach ($request->input('requisitionDetails') as $detail) {
    //             $requisitionDetail = new requisitionDetail([
    //                 'requisition_id' => $detail['requisition_id'],
    //                 'product_id' => $detail['product_id'],
    //                 'warehouse_stocked_item_id' => $detail['warehouse_stocked_item_id'],
    //                 'stocked_item_id' => $detail['stocked_item_id'],
    //                 'store_id' => $storeId, // Use the fetched store_id here too
    //                 'oldStock' => $detail['oldStock'],
    //                 'quantity' => $detail['quantity'],
    //                 'dept_id' => $detail['dept_id'],
    //                 'userName' => $detail['userName'],
    //                 'client' => $detail['client'],
    //                 'date' => $detail['date'],
    //             ]);
    //             $requisitionDetail->requisition_id = $requisition->id; // Link requisitionDetail to the requisition
    //             $requisitionDetail->save();
    //         }

    //         // Commit the transaction
    //         DB::commit();

    //         return response()->json([
    //             'message' => 'Requisition created successfully',
    //             'requisition' => $requisition,
    //             'requisitionDetail' => $requisition->requisitionDetail
    //         ], 201);

    //     } catch (\Exception $e) {
    //         // Rollback the transaction if something went wrong
    //         DB::rollBack();

    //         return response()->json([
    //             'error' => 'Failed to create Requisition: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }


    /**
     * Display the specified resource.
     *
     * @param  \App\requisition  $requisition
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
        // return requisition::with('requisitionDetail.product')->findOrFail($id);

        $requisition = Requisition::with(['requisitionDetail' => function ($query) {
            $query->join('products', 'requisition_details.product_id', '=', 'products.id')
                  ->join('stocked_items', 'requisition_details.stocked_item_id', '=', 'stocked_items.id')
                  ->join('warehouse_stocked_items', 'requisition_details.warehouse_stocked_item_id', '=', 'warehouse_stocked_items.id')
                  ->select(
                'requisition_details.*', // Select all fields from requisition_details
                'stocked_items.stock as requester_stock',
                'warehouse_stocked_items.stock as warehouse_stock',
                'products.id as product_id',
                'products.name as product_name',
                // 'products.stock',
            );
        }])

        ->findOrFail($id);
    
        return response()->json([
            'requisition' => $requisition
        ]);
    }


    public function pendingIssueId($id)
    {
        $requisition = Requisition::with(['requisitionDetail' => function ($query) {
            $query->join('products', 'requisition_details.product_id', '=', 'products.id')
                  ->join('stocked_items', 'requisition_details.stocked_item_id', '=', 'stocked_items.id')
                  ->join('warehouse_stocked_items', 'requisition_details.warehouse_stocked_item_id', '=', 'warehouse_stocked_items.id')
                  ->leftJoin('requisition_approvals', 'requisition_details.id', '=', 'requisition_approvals.requisition_detail_id')
                  ->leftJoin('requisition_issues', 'requisition_details.id', '=', 'requisition_issues.requisition_detail_id')
                  ->whereNull('requisition_issues.requisition_detail_id') // Filter out records that exist in requisition_issues
                  ->select(
                      'requisition_details.*', // Select all fields from requisition_details
                      'products.name as product_name',
                    //   'products.stock',
                      'stocked_items.stock as requester_stock',
                      'warehouse_stocked_items.stock as warehouse_stock',
                      'requisition_approvals.approvedQuantity',
                      'requisition_approvals.approved_by'
                  );
        }])
        ->join('stores', 'requisitions.store_id', '=', 'stores.id')
        ->select('requisitions.*', 'stores.storeName')
        ->where('requisitions.status', 'pending')
        ->findOrFail($id);
    
        return response()->json([
            'requisition' => $requisition
        ]);
    }

    public function reverseIssueId($id)
    {
        $requisition = Requisition::with(['requisitionDetail' => function ($query) {
            $query->join('products', 'requisition_details.product_id', '=', 'products.id')
                  ->join('stocked_items', 'requisition_details.stocked_item_id', '=', 'stocked_items.id')
                  ->join('warehouse_stocked_items', 'requisition_details.warehouse_stocked_item_id', '=', 'warehouse_stocked_items.id')
                  ->leftJoin('requisition_approvals', 'requisition_details.id', '=', 'requisition_approvals.requisition_detail_id')
                  ->leftJoin('requisition_issues', 'requisition_details.id', '=', 'requisition_issues.requisition_detail_id')
                //   ->whereNull('requisition_issues.requisition_detail_id') // Filter out records that exist in requisition_issues
                  ->select(
                      'requisition_details.*', // Select all fields from requisition_details
                      'products.name as product_name',
                      'requisition_issues.quantity_issued',
                      'stocked_items.stock as requester_stock',
                      'warehouse_stocked_items.stock as warehouse_stock',
                      'requisition_approvals.approvedQuantity',
                      'requisition_approvals.approved_by'
                  );
        }])
        ->join('stores', 'requisitions.store_id', '=', 'stores.id')
        ->select('requisitions.*', 'stores.storeName')
        // ->where('requisitions.status', 'pending')
        ->findOrFail($id);
    
        return response()->json([
            'requisition' => $requisition
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\requisition  $requisition
     * @return \Illuminate\Http\Response
     */
    public function edit(requisition $requisition)
    {
        //
    }
        
    public function updateRequisitionApproval(Request $request, $id)
    {
        // Begin transaction to ensure data consistency
        DB::beginTransaction();
    
        try {
            // Get the authenticated user's ID
            $userId = Auth::user()->id;
    
            // Fetch store_id from store_users table based on the authenticated user_id
            $storeUser = DB::table('store_users')->where('user_id', $userId)->first();
    
            if (!$storeUser) {
                return response()->json([
                    'error' => 'User does not have a store associated.'
                ], 400);
            }
    
            $storeId = $storeUser->store_id;
    
            // Fetch the existing requisition to update
            $requisition = Requisition::find($id);
    
            if (!$requisition) {
                return response()->json([
                    'error' => 'Requisition not found.'
                ], 404);
            }
    
            // Update the requisition record
            $requisition->update([
                // 'store_id' => $storeId,
                'issueStoreName' => $request->input('issueStoreName'),
                // 'user_id' => $userId,
                'requisitionLine' => $request->input('requisitionLine'),
                'requstedBy' => $request->input('requstedBy'),
                'isApproved' => $request->input('isApproved'),
                'type' => $request->input('type'),
                'status' => $request->input('status'),
                'supplier' => $request->input('supplier'),
                'receivedBy' => $request->input('receivedBy'),
                'requestedDate' => $request->input('requestedDate'),
                'receiveDate' => $request->input('receiveDate'),
                'note' => $request->input('note'),
            ]);
    
            // Create new RequisitionApproval records
            foreach ($request->input('requisitionApproval') as $approval) {
                // Validate each field or set default values to avoid undefined index errors
                $requisitionApproval = new RequisitionApproval([
                    'requisition_id' => $requisition->id, 
                    'requisition_detail_id' => $approval['requisition_detail_id'], 
                    'approved_by' => $approval['approved_by'] ?? 'Unknown', 
                    'isApproved' => $approval['isApproved'], 
                    'requestedQuantity' => $approval['requestedQuantity'] ?? 0, 
                    'approvedQuantity' => $approval['approvedQuantity'] ?? 0, 
                    'approval_note' => $approval['approval_note'] ?? null, 
                ]);
                $requisitionApproval->save();
            }
    
            // Commit the transaction
            DB::commit();
    
            return response()->json([
                'message' => 'Requisition updated successfully',
                'requisition' => $requisition,
                'requisitionApproval' => $requisition->requisitionApproval
            ], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();
    
            return response()->json([
                'error' => 'Failed to update Requisition: ' . $e->getMessage()
            ], 500);
        }
    } 

    // public function updateRequisitionIssues(Request $request, $id)
    // {
    //     // Begin transaction to ensure data consistency
    //     DB::beginTransaction();
    
    //     try {
    //         // Get the authenticated user's ID
    //         $userId = Auth::user()->id;
    //         $userName = Auth::user()->FullName;
    
    //         // Fetch store_id from store_users table based on the authenticated user_id
    //         $storeUser = DB::table('store_users')->where('user_id', $userId)->first();
    
    //         if (!$storeUser) {
    //             return response()->json([
    //                 'error' => 'User does not have a store associated.'
    //             ], 400);
    //         }
    
    //         $storeId = $storeUser->store_id;
    
    //         // Fetch the existing requisition to update
    //         $requisition = Requisition::find($id);
    
    //         if (!$requisition) {
    //             return response()->json([
    //                 'error' => 'Requisition not found.'
    //             ], 404);
    //         }
    
    //         // Update the requisition record
    //         $requisition->update([
    //             'store_id' => $storeId,
    //             'issueStoreName' => $request->input('issueStoreName'),
    //             'user_id' => $userId,
    //             'requisitionLine' => $request->input('requisitionLine'),
    //             'requstedBy' => $request->input('requstedBy'),
    //             'isApproved' => $request->input('isApproved'),
    //             'type' => $request->input('type'),
    //             'status' => $request->input('status'),
    //             'supplier' => $request->input('supplier'),
    //             'receivedBy' => $userName,
    //             'requestedDate' => $request->input('requestedDate'),
    //             'receiveDate' => $request->input('receiveDate'),
    //             'note' => $request->input('note'),
    //         ]);
    
    //         // Create new RequisitionIssue records and update stocks
    //         foreach ($request->input('requisitionIssue') as $issue) {
    //             // Increment the stock in stocked_items table based on issued quantity
    //             DB::table('stocked_items')
    //                 ->where('id', $issue['stocked_item_id']) // Use the passed stocked_item_id
    //                 ->increment('stock', $issue['quantity_issued']);
    
    //             // Fetch the updated stock from stocked_items
    //             $updatedStock = DB::table('stocked_items')
    //                 ->where('id', $issue['stocked_item_id'])
    //                 ->value('stock');
    
    //             // Save only necessary fields for RequisitionIssue
    //             $requisitionIssue = new RequisitionIssue([
    //                 'requisition_id' => $requisition->id,
    //                 'requisition_detail_id' => $issue['requisition_detail_id'],
    //                 'issued_by' => $issue['issued_by'] ?? 'Unknown',
    //                 'quantity_issued' => $issue['quantity_issued'],
    //                 'requester_stock' => $updatedStock - $issue['quantity_issued'], // Stock before the increment
    //                 'issuer_stock' => $issue['issuer_stock'] ?? 0,
    //                 'issuer_remaining_stock' => $issue['issuer_remaining_stock'] ?? 0,
    //                 'requester_current_stock' => $updatedStock, // Updated stock after increment
    //                 'issue_date' => $issue['issue_date'],
    //                 'issue_note' => $issue['issue_note'] ?? null,
    //             ]);
    //             $requisitionIssue->save();
    
    //             // Update warehouse_stocked_items table (Decrease stock based on issued quantity)
    //             DB::table('warehouse_stocked_items')
    //                 ->where('id', $issue['warehouse_stocked_item_id']) // Use the passed warehouse_stocked_item_id
    //                 ->decrement('stock', $issue['quantity_issued']);
    //         }
    
    //         // Commit the transaction
    //         DB::commit();
    
    //         return response()->json([
    //             'message' => 'Requisition updated successfully',
    //             'requisition' => $requisition,
    //             'requisitionIssue' => $requisition->requisitionIssue
    //         ], 200);
    
    //     } catch (\Exception $e) {
    //         // Rollback the transaction if something went wrong
    //         DB::rollBack();
    
    //         return response()->json([
    //             'error' => 'Failed to update Requisition: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }
    

    public function updateRequisitionIssues(Request $request, $id)
    {
        // Begin transaction to ensure data consistency
        DB::beginTransaction();

        try {
            // Get the authenticated user's ID
            $userId = Auth::user()->id;
            $userName = Auth::user()->FullName;

            // Fetch store_id from store_users table based on the authenticated user_id
            $storeUser = DB::table('store_users')->where('user_id', $userId)->first();

            if (!$storeUser) {
                return response()->json([
                    'error' => 'User does not have a store associated.'
                ], 400);
            }

            $storeId = $storeUser->store_id;

            // Fetch the existing requisition to update
            $requisition = Requisition::find($id);

            if (!$requisition) {
                return response()->json([
                    'error' => 'Requisition not found.'
                ], 404);
            }

            // Update the requisition record
            $requisition->update([
                // 'store_id' => $storeId,
                'issueStoreName' => $request->input('issueStoreName'),
                // 'user_id' => $userId,
                'requisitionLine' => $request->input('requisitionLine'),
                'requstedBy' => $request->input('requstedBy'),
                'isApproved' => $request->input('isApproved'),
                'type' => $request->input('type'),
                'status' => $request->input('status'),
                'supplier' => $request->input('supplier'),
                'receivedBy' => $userName,
                'requestedDate' => $request->input('requestedDate'),
                'receiveDate' => $request->input('receiveDate'),
                'note' => $request->input('note'),
            ]);

            // Create new RequisitionIssue records and update stocks
            foreach ($request->input('requisitionIssue') as $issue) {
                // Increment the stock in stocked_items table based on issued quantity
                DB::table('stocked_items')
                    ->where('id', $issue['stocked_item_id']) // Use the passed stocked_item_id
                    ->increment('stock', $issue['quantity_issued']);

                // Fetch the updated stock from stocked_items
                $updatedStock = DB::table('stocked_items')
                    ->where('id', $issue['stocked_item_id'])
                    ->value('stock');

                // Decrement stock in warehouse_stocked_items table
                DB::table('warehouse_stocked_items')
                    ->where('id', $issue['warehouse_stocked_item_id'])
                    ->decrement('stock', $issue['quantity_issued']);

                // Fetch the updated stock from warehouse_stocked_items
                $updatedWarehouseStock = DB::table('warehouse_stocked_items')
                    ->where('id', $issue['warehouse_stocked_item_id'])
                    ->value('stock');

                // Save only necessary fields for RequisitionIssue
                $requisitionIssue = new RequisitionIssue([
                    'requisition_id' => $requisition->id,
                    'requisition_detail_id' => $issue['requisition_detail_id'],
                    'issued_by' => $issue['issued_by'] ?? 'Unknown',
                    'quantity_issued' => $issue['quantity_issued'],
                    'requester_stock' => $updatedStock - $issue['quantity_issued'], // Stock before the increment
                    'issuer_stock' => $issue['issuer_stock'] ?? 0,
                    'issuer_remaining_stock' => $updatedWarehouseStock, // Use the updated warehouse stock
                    'requester_current_stock' => $updatedStock, // Updated stock after increment
                    'issue_date' => $issue['issue_date'],
                    'issue_note' => $issue['issue_note'] ?? null,
                ]);
                $requisitionIssue->save();
            }

            // Commit the transaction
            DB::commit();

            return response()->json([
                'message' => 'Requisition updated successfully',
                'requisition' => $requisition,
                'requisitionIssue' => $requisition->requisitionIssue
            ], 200);

        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();

            return response()->json([
                'error' => 'Failed to update Requisition: ' . $e->getMessage()
            ], 500);
        }
    }


    public function reverseRequisitionIssues(Request $request, $id)
    {
        // Begin transaction to ensure data consistency
        DB::beginTransaction();
    
        try {
            // Get the authenticated user's ID
            $userId = Auth::user()->id;
    
            // Fetch store_id from store_users table based on the authenticated user_id
            $storeUser = DB::table('store_users')->where('user_id', $userId)->first();
    
            if (!$storeUser) {
                return response()->json([
                    'error' => 'User does not have a store associated.'
                ], 400);
            }
    
            $storeId = $storeUser->store_id;
    
            // No need to fetch or update the requisition record if we're only updating stock quantities
    
            // Update stock quantities directly
            foreach ($request->input('requisitionIssue') as $issue) {
                // Update warehouse_stocked_items table (Increase stock based on issued quantity)
                DB::table('warehouse_stocked_items')
                    ->where('id', $issue['warehouse_stocked_item_id'])
                    ->decrement('stock', $issue['quantity_issued']);
                    // ->increment('stock', $issue['quantity_issued']);
    
                // Update stocked_items table (Decrease stock based on issued quantity)
                DB::table('stocked_items')
                    ->where('id', $issue['stocked_item_id'])
                    // ->decrement('stock', $issue['quantity_issued']);
                    ->increment('stock', $issue['quantity_issued']);
            }
    
            // Commit the transaction
            DB::commit();
    
            return response()->json([
                'message' => 'Stock quantities updated successfully'
            ], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();
    
            return response()->json([
                'error' => 'Failed to update stock quantities: ' . $e->getMessage()
            ], 500);
        }
    }
    
    
    // public function update(Request $request, $id)
    // {
    //     $data = $request->all();
    
    //     $record = requisition::find($id);
    
    //     if ($record) {
    //         $record->update($data);
    //     } else {
    //         requisition::create($data);
    //     }
    
    //     return response()->json(['message' => 'Record saved or updated successfully']);
    // }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\requisition  $requisition
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $requisition = requisition::findOrFail($id);
        $requisition->delete();

        return 204;
       }

    //    Requistion report
    
    // public function getAllRequisitionReport() {
    //     $requisition = Requisition::with(['requisitionDetail' => function ($query) {
    //         $query->join('products', 'requisition_details.product_id', '=', 'products.id')
    //         ->join('requisition_approvals', 'requisition_approvals.requisition_detail_id', '=', 'requisition_details.id')
    //               ->select(
    //                   'requisition_details.*',
    //                   'requisition_approvals.*',
    //                   'products.name as product_name'
    //               );
    //     }])
    //     ->select('requisitions.*', 'stores.storeName as store_name')
    //     ->leftJoin('stores', 'requisitions.store_id', '=', 'stores.id')
    //     ->where('requisitions.type', 'Requisition')
    //     ->get();
    
    //     return $requisition;
    // }

    public function getAllRequisitionReport(Request $request)
    {
        // Get input parameters from request
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $storeId = $request->input('store_id');

        // Start building the query
        $query = Requisition::with(['requisitionDetail' => function ($query) {
            $query->join('products', 'requisition_details.product_id', '=', 'products.id')
                ->join('requisition_approvals', 'requisition_approvals.requisition_detail_id', '=', 'requisition_details.id')
                ->select(
                    'requisition_details.*',
                    'requisition_approvals.*',
                    'products.name as product_name'
                );
        }])
        ->select('requisitions.*', 'stores.storeName as store_name')
        ->leftJoin('stores', 'requisitions.store_id', '=', 'stores.id')
        ->where('requisitions.type', 'Requisition');

        // Apply store filter first if provided
        if ($storeId && $storeId !== 'All') {
            $query->where('requisitions.store_id', (int)$storeId);
        }

        // Then apply date range filter if provided
        if ($startDate && $endDate) {
            try {
                $start = Carbon::parse($startDate)->startOfDay();
                $end = Carbon::parse($endDate)->endOfDay();
                
                $query->whereBetween('requisitions.created_at', [$start, $end]);
            } catch (\Exception $e) {
                // Log error but continue with other filters
                \Log::error('Date parsing error', [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // For debugging - log the final query
        \Log::debug('Final Query', [
            'sql' => $query->toSql(),
            'bindings' => $query->getBindings()
        ]);

        return $query->orderBy('requisitions.created_at', 'desc')->get();
    }

    public function requisitionApprovalReport(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $storeId = $request->input('store_id');

        $query = Requisition::with(['requisitionDetail' => function ($query) {
            $query->join('products', 'requisition_details.product_id', '=', 'products.id')
                ->join('requisition_approvals', 'requisition_approvals.requisition_detail_id', '=', 'requisition_details.id')
                ->select(
                    'requisition_details.*',
                    'requisition_approvals.*',
                    'products.name as product_name'
                );
        }])
        ->select('requisitions.*', 'stores.storeName as store_name')
        ->leftJoin('stores', 'requisitions.store_id', '=', 'stores.id')
        ->where('requisitions.type', 'Requisition')
        ->where('requisitions.isApproved', 'Yes');

        if ($storeId && $storeId !== 'All') {
            $query->where('requisitions.store_id', (int)$storeId);
        }

        if ($startDate && $endDate) {
            try {
                $start = Carbon::parse($startDate)->startOfDay();
                $end = Carbon::parse($endDate)->endOfDay();
                $query->whereBetween('requisitions.created_at', [$start, $end]);
            } catch (\Exception $e) {
                \Log::error('Date parsing error in requisitionApprovalReport', [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $query->orderBy('requisitions.created_at', 'desc')->get();
    }


    public function getRequisitioIssuenReport(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $storeId = $request->input('store_id');

        $query = Requisition::with(['requisitionDetail' => function ($query) {
            $query->join('products', 'requisition_details.product_id', '=', 'products.id')
                ->join('requisition_issues', 'requisition_issues.requisition_detail_id', '=', 'requisition_details.id')
                ->select(
                    'requisition_details.*',
                    'requisition_issues.*',
                    'products.name as product_name'
                );
        }])
        ->select('requisitions.*', 'stores.storeName as store_name')
        ->leftJoin('stores', 'requisitions.store_id', '=', 'stores.id')
        ->where('requisitions.type', 'Requisition')
        ->where('requisitions.status', 'completed');

        if ($storeId && $storeId !== 'All') {
            $query->where('requisitions.store_id', (int)$storeId);
        }

        if ($startDate && $endDate) {
            try {
                $start = Carbon::parse($startDate)->startOfDay();
                $end = Carbon::parse($endDate)->endOfDay();
                $query->whereBetween('requisitions.created_at', [$start, $end]);
            } catch (\Exception $e) {
                \Log::error('Date parsing error in getRequisitioIssuenReport', [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $query->orderBy('requisitions.created_at', 'desc')->get();
    }

    
}
