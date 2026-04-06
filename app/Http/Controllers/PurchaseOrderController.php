<?php

namespace App\Http\Controllers;

use App\purchaseOrder;
use App\purchaseOrderDetail;
use App\PurchaseOrderApproval;
use App\PurchaseOrderReceival;
use App\product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PurchaseOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $purchaseOrder = PurchaseOrder::with('purchaseOrderDetail.product', 'purchaseOrderDetail.supplier')
        // ->where('selected', '=', 0)
        ->orderBy('created_at', 'desc')
        ->get();

        return $purchaseOrder;
    }

    // public function orderWithDetails() {
    //     $orderItems = PurchaseOrder::with('orderPayment')
    //     ->orderBy('created_at', 'desc')
    //     ->get();

    //     return $orderItems;
    // }

    public function unapprovedOrders()
    {
       $unapprovedOrders = purchaseOrder::where('isApproved', '=', 0)
       ->orderBy('poNumber')
       ->get();

       return $unapprovedOrders;
    }

    // GET UNIQUE NUMBER
    public function purchaseOrderSerial()
    {
        $record = purchaseOrder::select('id')
        ->orderBy('created_at','desc')
        ->withTrashed()
        ->first();

        $id = $record ? $record->id : '0';   

        return $id + 1;
    }
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function purchaseOrderNo()
    {
        $purchaseOrderNo = purchaseOrder::withTrashed()
        ->whereDate('created_at', Carbon::today())
        ->orderByDesc('created_at')
        ->get();;

        return $purchaseOrderNo;
    }

    public function topOneOrder()
    {
        $topOneOrder = purchaseOrder::withTrashed()
        ->Limit(1)
        ->orderByDesc('created_at')
        ->get();

        return $topOneOrder;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    //  public function purchaseOrder(Request $request)
    //  {
    //      // Begin transaction to ensure data consistency
    //      DB::beginTransaction();
     
    //      try {
    //          // Get the authenticated user's ID
    //          $userId = Auth::user()->id;
    //          $name = Auth::user()->FullName;

    //          // Fetch store_id from store_users table based on the authenticated user_id
    //          $storeUser = DB::table('store_users')->where('user_id', $userId)->first();
     
    //          if (!$storeUser) {
    //              return response()->json([
    //                  'error' => 'User does not have a store associated.'
    //              ], 400);
    //          }
     
    //          $storeId = $storeUser->store_id;
     
    //          // Generate the current date for orderDate
    //          $currentDate = Carbon::now()->toDateString(); // e.g., "2024-09-26"
     
    //          // Create the requisition record with the fetched store_id
    //          $purchaseOrder = purchaseOrder::create([
    //              'user_id' => $userId,
    //              'store_id' => $storeId,
    //              'poNumber' => $request->input('poNumber'),
    //              'invoiceNo' => $request->input('invoiceNo'),
    //              'isApproved' => $request->input('isApproved'),
    //              'supplier_id' => $request->input('supplier_id'),
    //              'status' => $request->input('status'),
    //              'vat' => $request->input('vat'),
    //              'discount' => $request->input('discount'),
    //              'note' => $request->input('note'),
    //              'paymentType' => $request->input('paymentType'),
    //              'orderedBy' => $request->input('orderedBy'),
    //              'orderDate' => $currentDate, // Set the current date as the orderDate
    //              'approveDate' => $request->input('approveDate'),
    //              'receiveDate' => $request->input('receiveDate'),
    //              'receivedBy' => $request->input('receivedBy'),
    //          ]);
     
    //          // Generate poNumber dynamically: current date (YYYYMMDD) + requisition_id
    //          $poNumber = Carbon::now()->format('Ymd') . $purchaseOrder->id;
     
    //          // Update the requisition record with the generated poNumber
    //          $purchaseOrder->update([
    //              'poNumber' => $poNumber,
    //          ]);
     
    //          // Create the associated requisitionDetail records
    //          foreach ($request->input('purchaseOrderDetails') as $detail) {
    //              $purchaseOrderDetails = new PurchaseOrderDetail([
    //                  'purchase_order_id' => $purchaseOrder->id,
    //                  'product_id' => $detail['product_id'],
    //                  'warehouse_stocked_item_id' => $detail['warehouse_stocked_item_id'],
    //                  'store_id' => $storeId,
    //                  'supplier_id' => $detail['supplier_id'],
    //                  'quantity' => $detail['quantity'],
    //                  'oldStock' => $detail['oldStock'],
    //                  'dept_id' => $detail['dept_id'],
    //                  'userName' => $name,
    //                  'client' => $detail['client'],
    //              ]);
    //              $purchaseOrderDetails->save();
    //          }
     
    //          // Commit the transaction
    //          DB::commit();
     
    //          return response()->json([
    //              'message' => 'Requisition created successfully',
    //              'purchaseOrder' => $purchaseOrder,
    //              'purchaseOrderDetails' => $purchaseOrder->purchaseOrderDetails
    //          ], 201);
     
    //      } catch (\Exception $e) {
    //          // Rollback the transaction if something went wrong
    //          DB::rollBack();
     
    //          return response()->json([
    //              'error' => 'Failed to create purchase order: ' . $e->getMessage()
    //          ], 500);
    //      }
    //  }


    public function purchaseOrder(Request $request)
    {
        // Begin transaction to ensure data consistency
        DB::beginTransaction();

        try {
            // Get the authenticated user's ID
            $userId = Auth::user()->id;
            $name = Auth::user()->FullName;

            // Fetch store_id from store_users table based on the authenticated user_id
            $storeUser = DB::table('store_users')->where('user_id', $userId)->first();

            if (!$storeUser) {
                return response()->json([
                    'error' => 'User does not have a store associated.'
                ], 400);
            }

            $storeId = $storeUser->store_id;

            // Generate the current date for orderDate
            $currentDate = Carbon::now()->toDateString(); // e.g., "2024-09-26"

            // Create the purchase order record
            $purchaseOrder = purchaseOrder::create([
                'user_id' => $userId,
                'store_id' => $storeId,
                'poNumber' => $request->input('poNumber'),
                'invoiceNo' => $request->input('invoiceNo'),
                'isApproved' => $request->input('isApproved'),
                'supplier_id' => $request->input('supplier_id'),
                'status' => $request->input('status'),
                'vat' => $request->input('vat'),
                'discount' => $request->input('discount'),
                'note' => $request->input('note'),
                'paymentType' => $request->input('paymentType'),
                'orderedBy' => $request->input('orderedBy'),
                'orderDate' => $currentDate, // Set the current date as the orderDate
                'approveDate' => $request->input('approveDate'),
                'receiveDate' => $request->input('receiveDate'),
                'receivedBy' => $request->input('receivedBy'),
            ]);

            // Generate poNumber dynamically: current date (YYYYMMDD) + purchase_order_id
            $poNumber = Carbon::now()->format('Ymd') . $purchaseOrder->id;

            // Update the purchase order record with the generated poNumber
            $purchaseOrder->update([
                'poNumber' => $poNumber,
            ]);

            // Create the associated purchaseOrderDetail records
            foreach ($request->input('purchaseOrderDetails') as $detail) {
                $purchaseOrderDetails = new PurchaseOrderDetail([
                    'purchase_order_id' => $purchaseOrder->id,
                    'product_id' => $detail['product_id'],
                    'warehouse_stocked_item_id' => $detail['warehouse_stocked_item_id'],
                    'store_id' => $storeId,
                    'supplier_id' => $detail['supplier_id'],
                    'quantity' => $detail['quantity'],
                    'oldStock' => $detail['oldStock'],
                    'dept_id' => $detail['dept_id'],
                    'userName' => $name,
                    'client' => $detail['client'],
                ]);
                $purchaseOrderDetails->save();

                // Update product's cost price (CpriceSingle) if it's set
                if (isset($detail['CpriceSingle'])) {
                    DB::table('products')
                        ->where('id', $detail['product_id'])
                        ->update(['CpriceSingle' => $detail['CpriceSingle']]);
                }
            }

            // Commit the transaction
            DB::commit();

            return response()->json([
                'message' => 'Purchase order created successfully',
                'purchaseOrder' => $purchaseOrder,
                'purchaseOrderDetails' => $purchaseOrder->purchaseOrderDetails
            ], 201);

        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();

            return response()->json([
                'error' => 'Failed to create purchase order: ' . $e->getMessage()
            ], 500);
        }
    }

     public function purchaseOrderApproval(Request $request, $id)
     {
         DB::beginTransaction();
     
         try {
             $userId = Auth::user()->id;
             $name = Auth::user()->FullName;
     
             $currentDate = Carbon::now()->toDateString(); // e.g., "2024-09-26"
     
             $purchaseOrder = purchaseOrder::find($id);
     
             if ($purchaseOrder) {
                 $purchaseOrder->update([
                     'user_id' => $request->input('user_id'),
                     'store_id' => $request->input('store_id'),
                     'poNumber' => $request->input('poNumber'), // Keep the existing poNumber
                     'invoiceNo' => $request->input('invoiceNo'),
                     'isApproved' => $request->input('isApproved'),
                     'supplier_id' => $request->input('supplier_id'),
                     'status' => $request->input('status'),
                     'vat' => $request->input('vat'),
                     'discount' => $request->input('discount'),
                     'note' => $request->input('note'),
                     'paymentType' => $request->input('paymentType'),
                     'orderedBy' => $request->input('orderedBy'),
                     'orderDate' => $request->input('orderDate'),
                     'approveDate' => $currentDate,
                     'receiveDate' => $request->input('receiveDate'),
                     'receivedBy' => $request->input('receivedBy'),
                 ]);
             } else {
                 return response()->json([
                     'error' => 'Purchase order not found.'
                 ], 404);
             }     

             // Create the associated requisitionDetail records
             foreach ($request->input('PurchaseOrderApproval') as $detail) {
                 $PurchaseOrderApproval = new PurchaseOrderApproval([
                     'purchase_order_id' => $detail['purchase_order_id'],
                     'product_id' => $detail['product_id'],
                     'warehouse_stocked_item_id' => $detail['warehouse_stocked_item_id'],
                     'store_id' =>  $detail['store_id'],
                     'supplier_id' => $detail['supplier_id'],
                     'orderedQuantity' => $detail['orderedQuantity'],
                     'approvedQuantity' => $detail['approvedQuantity'], 
                     'approved_by' => $detail['approved_by'],
                    //  'approval_note' => $detail['approval_note'],
                     'userName' =>  $name,
                 ]);
                 $PurchaseOrderApproval->save();
             }
     
             // Commit the transaction
             DB::commit();
     
             return response()->json([
                 'message' => 'Requisition created successfully',
                 'purchaseOrder' => $purchaseOrder,
                 'PurchaseOrderApproval' => $purchaseOrder->PurchaseOrderApproval
             ], 201);
     
         } catch (\Exception $e) {
             // Rollback the transaction if something went wrong
             DB::rollBack();
     
             return response()->json([
                 'error' => 'Failed to create purchase order: ' . $e->getMessage()
             ], 500);
         }
     }

    public function saveNoWarehousePurchaseOrder(Request $request)
    {
        // Begin transaction to ensure data consistency
        DB::beginTransaction();

        try {
            // Get the authenticated user's ID
            $userId = Auth::user()->id;
            $name = Auth::user()->FullName;

            // Fetch store_id from store_users table based on the authenticated user_id
            $storeUser = DB::table('store_users')->where('user_id', $userId)->first();

            if (!$storeUser) {
                return response()->json([
                    'error' => 'User does not have a store associated.'
                ], 400);
            }

            $storeId = $storeUser->store_id;

            // Generate the current date for orderDate
            $currentDate = Carbon::now()->toDateString(); // e.g., "2024-09-26"

            // Create the purchase order record
            $purchaseOrder = purchaseOrder::create([
                'user_id' => $userId,
                'store_id' => $storeId,
                'poNumber' => $request->input('poNumber'),
                'invoiceNo' => $request->input('invoiceNo'),
                'isApproved' => $request->input('isApproved'),
                'supplier_id' => $request->input('supplier_id'),
                'status' => $request->input('status'),
                'vat' => $request->input('vat'),
                'discount' => $request->input('discount'),
                'note' => $request->input('note'),
                'paymentType' => $request->input('paymentType'),
                'orderedBy' => $request->input('orderedBy'),
                'orderDate' => $currentDate, // Set the current date as the orderDate
                'approveDate' => $request->input('approveDate'),
                'receiveDate' => $request->input('receiveDate'),
                'receivedBy' => $request->input('receivedBy'),
            ]);

            // Generate poNumber dynamically: current date (YYYYMMDD) + purchase_order_id
            $poNumber = Carbon::now()->format('Ymd') . $purchaseOrder->id;

            // Update the purchase order record with the generated poNumber
            $purchaseOrder->update([
                'poNumber' => $poNumber,
            ]);

            // Create the associated purchaseOrderDetail records
            foreach ($request->input('purchaseOrderDetails') as $detail) {
                $purchaseOrderDetails = new PurchaseOrderDetail([
                    'purchase_order_id' => $purchaseOrder->id,
                    'product_id' => $detail['product_id'],
                    'stocked_item_id' => $detail['stocked_item_id'],
                    'store_id' => $storeId,
                    'supplier_id' => $detail['supplier_id'],
                    'quantity' => $detail['quantity'],
                    'oldStock' => $detail['oldStock'],
                    'dept_id' => $detail['dept_id'],
                    'userName' => $name,
                    'client' => $detail['client'],
                ]);
                $purchaseOrderDetails->save();

                // Update product's cost price (CpriceSingle) if it's set
                if (isset($detail['CpriceSingle'])) {
                    DB::table('products')
                        ->where('id', $detail['product_id'])
                        ->update(['CpriceSingle' => $detail['CpriceSingle']]);
                }
            }

            // Commit the transaction
            DB::commit();

            return response()->json([
                'message' => 'Purchase order created successfully',
                'purchaseOrder' => $purchaseOrder,
                'purchaseOrderDetails' => $purchaseOrder->purchaseOrderDetails
            ], 201);

        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();

            return response()->json([
                'error' => 'Failed to create purchase order: ' . $e->getMessage()
            ], 500);
        }
    }

     public function noWarehousePurchaseOrderApproval(Request $request, $id)
     {
         DB::beginTransaction();
     
         try {
             $userId = Auth::user()->id;
             $name = Auth::user()->FullName;
     
             $currentDate = Carbon::now()->toDateString(); // e.g., "2024-09-26"
     
             $purchaseOrder = purchaseOrder::find($id);
     
             if ($purchaseOrder) {
                 $purchaseOrder->update([
                     'user_id' => $request->input('user_id'),
                     'store_id' => $request->input('store_id'),
                     'poNumber' => $request->input('poNumber'), // Keep the existing poNumber
                     'invoiceNo' => $request->input('invoiceNo'),
                     'isApproved' => $request->input('isApproved'),
                     'supplier_id' => $request->input('supplier_id'),
                     'status' => $request->input('status'),
                     'vat' => $request->input('vat'),
                     'discount' => $request->input('discount'),
                     'note' => $request->input('note'),
                     'paymentType' => $request->input('paymentType'),
                     'orderedBy' => $request->input('orderedBy'),
                     'orderDate' => $request->input('orderDate'),
                     'approveDate' => $currentDate,
                     'receiveDate' => $request->input('receiveDate'),
                     'receivedBy' => $request->input('receivedBy'),
                 ]);
             } else {
                 return response()->json([
                     'error' => 'Purchase order not found.'
                 ], 404);
             }     

             // Create the associated requisitionDetail records
             foreach ($request->input('PurchaseOrderApproval') as $detail) {
                 $PurchaseOrderApproval = new PurchaseOrderApproval([
                     'purchase_order_id' => $detail['purchase_order_id'],
                     'product_id' => $detail['product_id'],
                     'stocked_item_id' => $detail['stocked_item_id'],
                     'store_id' =>  $detail['store_id'],
                     'supplier_id' => $detail['supplier_id'],
                     'orderedQuantity' => $detail['orderedQuantity'],
                     'approvedQuantity' => $detail['approvedQuantity'], 
                     'approved_by' => $detail['approved_by'],
                    //  'approval_note' => $detail['approval_note'],
                     'userName' =>  $name,
                 ]);
                 $PurchaseOrderApproval->save();
             }
     
             // Commit the transaction
             DB::commit();
     
             return response()->json([
                 'message' => 'Requisition created successfully',
                 'purchaseOrder' => $purchaseOrder,
                 'PurchaseOrderApproval' => $purchaseOrder->PurchaseOrderApproval
             ], 201);
     
         } catch (\Exception $e) {
             // Rollback the transaction if something went wrong
             DB::rollBack();
     
             return response()->json([
                 'error' => 'Failed to create purchase order: ' . $e->getMessage()
             ], 500);
         }
     }
     
     public function noWarehousePurchaseOrderReceived(Request $request, $id) // Assuming $id is passed as a parameter
     {
         DB::beginTransaction();
     
         try {
             $userId = Auth::user()->id;
     
             $storeUser = DB::table('store_users')->where('user_id', $userId)->first();
     
             $currentDate = Carbon::now()->toDateString();
     
             // Fetch the purchase order
             $purchaseOrder = PurchaseOrder::find($id);
     
             // Check if purchase order exists
             if ($purchaseOrder) {
                 $purchaseOrder->update([
                     'invoiceNo' => $request->input('invoiceNo'),
                     'status' => $request->input('status'),
                     'paymentType' => $request->input('paymentType'),
                     'receiveDate' => $currentDate,
                     'receivedBy' => $request->input('receivedBy'),
                 ]);
             } else {
                 return response()->json([
                     'error' => 'Purchase order not found.'
                 ], 404);
             }
     
             // Loop through PurchaseOrderReceival details
             foreach ($request->input('PurchaseOrderReceival') as $detail) {
                 $PurchaseOrderReceival = new PurchaseOrderReceival([
                     'purchase_order_id' => $purchaseOrder->id,
                     'product_id' => $detail['product_id'],
                     'stocked_item_id' => $detail['stocked_item_id'],
                     'store_id' => $detail['store_id'],
                     'supplier_id' => $detail['supplier_id'],
                     'orderedQuantity' => $detail['orderedQuantity'],
                     'approvedQuantity' => $detail['approvedQuantity'],
                     'receivedQuantity' => $detail['receivedQuantity'],
                     'oldStock' => $detail['oldStock'],
                     'newStockInUnits' => $detail['newStockInUnits'],
                     'received_by' => $detail['received_by'],
                     'CpricePack' => $detail['CpricePack'],
                     'batchNumber' => $detail['batchNumber'],
                     'expiryDate' => $detail['expiryDate'],
                     'userName' => $detail['userName'],
                     'dept_id' => $detail['dept_id'],
                     'client' => $detail['client'],
                 ]);
                 $PurchaseOrderReceival->save();
     
                 // Update warehouse_stocked_items for each product received
                 DB::table('stocked_items')
                     ->where('id', $detail['stocked_item_id'])
                     ->increment('stock', $detail['newStockInUnits']);
     
                 // Update product information (batch number, price, expiry date)
                 DB::table('products')
                     ->where('id', $detail['product_id'])
                     ->update([
                         'CpricePack' => $detail['CpricePack'],
                         'expiryDate' => $detail['expiryDate'],
                         'batchNumber' => $detail['batchNumber'],
                     ]);
             }
     
             // Commit the transaction
             DB::commit();
     
             return response()->json([
                 'message' => 'Purchase order updated successfully',
                 'purchaseOrder' => $purchaseOrder,
                 'PurchaseOrderReceival' => $purchaseOrder->PurchaseOrderReceival
             ], 201);
     
         } catch (\Exception $e) {
             // Rollback the transaction if something went wrong
             DB::rollBack();
     
             return response()->json([
                 'error' => 'Failed to update purchase order: ' . $e->getMessage()
             ], 500);
         }
     }

     public function purchaseOrderReceived(Request $request, $id) // Assuming $id is passed as a parameter
     {
         DB::beginTransaction();
     
         try {
             $userId = Auth::user()->id;
     
             $storeUser = DB::table('store_users')->where('user_id', $userId)->first();
     
             $currentDate = Carbon::now()->toDateString();
     
             // Fetch the purchase order
             $purchaseOrder = PurchaseOrder::find($id);
     
             // Check if purchase order exists
             if ($purchaseOrder) {
                 $purchaseOrder->update([
                     'invoiceNo' => $request->input('invoiceNo'),
                     'status' => $request->input('status'),
                     'paymentType' => $request->input('paymentType'),
                     'receiveDate' => $currentDate,
                     'receivedBy' => $request->input('receivedBy'),
                 ]);
             } else {
                 return response()->json([
                     'error' => 'Purchase order not found.'
                 ], 404);
             }
     
             // Loop through PurchaseOrderReceival details
             foreach ($request->input('PurchaseOrderReceival') as $detail) {
                 $PurchaseOrderReceival = new PurchaseOrderReceival([
                     'purchase_order_id' => $purchaseOrder->id,
                     'product_id' => $detail['product_id'],
                     'warehouse_stocked_item_id' => $detail['warehouse_stocked_item_id'],
                     'store_id' => $detail['store_id'],
                     'supplier_id' => $detail['supplier_id'],
                     'orderedQuantity' => $detail['orderedQuantity'],
                     'approvedQuantity' => $detail['approvedQuantity'],
                     'receivedQuantity' => $detail['receivedQuantity'],
                     'oldStock' => $detail['oldStock'],
                     'newStockInUnits' => $detail['newStockInUnits'],
                     'received_by' => $detail['received_by'],
                     'CpricePack' => $detail['CpricePack'],
                     'batchNumber' => $detail['batchNumber'],
                     'expiryDate' => $detail['expiryDate'],
                     'userName' => $detail['userName'],
                     'dept_id' => $detail['dept_id'],
                     'client' => $detail['client'],
                 ]);
                 $PurchaseOrderReceival->save();
     
                 // Update warehouse_stocked_items for each product received
                 DB::table('stocked_items')
                     ->where('id', $detail['stocked_item_id'])
                     ->increment('stock', $detail['newStockInUnits']);
     
                 // Update product information (batch number, price, expiry date)
                 DB::table('products')
                     ->where('id', $detail['product_id'])
                     ->update([
                         'CpricePack' => $detail['CpricePack'],
                         'expiryDate' => $detail['expiryDate'],
                         'batchNumber' => $detail['batchNumber'],
                     ]);
             }
     
             // Commit the transaction
             DB::commit();
     
             return response()->json([
                 'message' => 'Purchase order updated successfully',
                 'purchaseOrder' => $purchaseOrder,
                 'PurchaseOrderReceival' => $purchaseOrder->PurchaseOrderReceival
             ], 201);
     
         } catch (\Exception $e) {
             // Rollback the transaction if something went wrong
             DB::rollBack();
     
             return response()->json([
                 'error' => 'Failed to update purchase order: ' . $e->getMessage()
             ], 500);
         }
     }

    //  public function purchaseOrderReceived(Request $request, $id) // Assuming $id is passed as a parameter
    //  {
    //      DB::beginTransaction();
     
    //      try {
    //          $userId = Auth::user()->id;
     
    //          $storeUser = DB::table('store_users')->where('user_id', $userId)->first();
     
    //          $currentDate = Carbon::now()->toDateString();
     
    //          // Fetch the purchase order
    //          $purchaseOrder = PurchaseOrder::find($id);
     
    //          // Check if purchase order exists
    //          if ($purchaseOrder) {
    //              $purchaseOrder->update([
    //                  'invoiceNo' => $request->input('invoiceNo'),
    //                  'status' => $request->input('status'),
    //                  'paymentType' => $request->input('paymentType'),
    //                  'receiveDate' => $currentDate,
    //                  'receivedBy' => $request->input('receivedBy'),
    //              ]);
    //          } else {
    //              return response()->json([
    //                  'error' => 'Purchase order not found.'
    //              ], 404);
    //          }
     
    //          // Loop through PurchaseOrderReceival details
    //          foreach ($request->input('PurchaseOrderReceival') as $detail) {
    //              $PurchaseOrderReceival = new PurchaseOrderReceival([
    //                  'purchase_order_id' => $purchaseOrder->id,
    //                  'product_id' => $detail['product_id'],
    //                  'warehouse_stocked_item_id' => $detail['warehouse_stocked_item_id'],
    //                  'store_id' => $detail['store_id'],
    //                  'supplier_id' => $detail['supplier_id'],
    //                  'orderedQuantity' => $detail['orderedQuantity'],
    //                  'approvedQuantity' => $detail['approvedQuantity'],
    //                  'receivedQuantity' => $detail['receivedQuantity'],
    //                  'oldStock' => $detail['oldStock'],
    //                  'newStockInUnits' => $detail['newStockInUnits'],
    //                  'received_by' => $detail['received_by'],
    //                  'CpricePack' => $detail['CpricePack'],
    //                  'batchNumber' => $detail['batchNumber'],
    //                  'expiryDate' => $detail['expiryDate'],
    //                  'userName' => $detail['userName'],
    //                  'dept_id' => $detail['dept_id'],
    //                  'client' => $detail['client'],
    //              ]);
    //              $PurchaseOrderReceival->save();
     
    //              // Update warehouse_stocked_items for each product received
    //              DB::table('warehouse_stocked_items')
    //                  ->where('id', $detail['warehouse_stocked_item_id'])
    //                  ->increment('stock', $detail['newStockInUnits']);
     
    //              // Update product information (batch number, price, expiry date)
    //              DB::table('products')
    //                  ->where('id', $detail['product_id'])
    //                  ->update([
    //                      'CpricePack' => $detail['CpricePack'],
    //                      'expiryDate' => $detail['expiryDate'],
    //                      'batchNumber' => $detail['batchNumber'],
    //                  ]);
    //          }
     
    //          // Commit the transaction
    //          DB::commit();
     
    //          return response()->json([
    //              'message' => 'Purchase order updated successfully',
    //              'purchaseOrder' => $purchaseOrder,
    //              'PurchaseOrderReceival' => $purchaseOrder->PurchaseOrderReceival
    //          ], 201);
     
    //      } catch (\Exception $e) {
    //          // Rollback the transaction if something went wrong
    //          DB::rollBack();
     
    //          return response()->json([
    //              'error' => 'Failed to update purchase order: ' . $e->getMessage()
    //          ], 500);
    //      }
    //  }
     
     
     
    public function store(Request $request)
    {
        return purchaseOrder::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\purchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $purchaseOrder = purchaseOrder::with(['purchaseOrderDetail' => function ($query) {
            $query->join('products', 'purchase_order_details.product_id', '=', 'products.id')
                  ->select(
                      'purchase_order_details.*', // Select all fields from purchase_order_details
                      'products.id as product_id',
                      'products.name as product_name',
                      'products.CpricePack',
                      'products.SpricePack',
                      'products.SpriceSingle',
                      'products.batchNumber',
                      'products.expiryDate',
                  );
        }])
        ->join('suppliers', 'purchase_orders.supplier_id', '=', 'suppliers.id') // Join the suppliers table with purchase_orders
        ->select(
            'purchase_orders.*',               // Select all fields from purchase_orders
            'suppliers.description as supplier' // Fetch supplier's description
        )
        ->findOrFail($id);
    
        return response()->json([
            'purchaseOrder' => $purchaseOrder
        ]);
    }

    public function noWarehousePurchaseOrderReceiveDetail($id)
    {
        $purchaseOrder = purchaseOrder::with(['purchaseOrderApproval' => function ($query) {
            $query->join('products', 'purchase_order_approvals.product_id', '=', 'products.id')
                  ->join('stocked_items', 'purchase_order_approvals.stocked_item_id', '=', 'stocked_items.id')
                  ->select(
                      'purchase_order_approvals.*', 
                      'products.id as product_id',
                      'products.name as product_name',
                      'products.qtyPerSalesPresentation',
                    //   'products.qtyPerSalesPresentation',
                      'products.salesPresentation',
                      'products.presentation',
                      'products.CpricePack',
                      'products.SpricePack',
                      'products.SpriceSingle',
                      'products.batchNumber',
                      'products.expiryDate',
                      'stocked_items.stock as warehouse_stock',
                  );
        }])
        ->join('suppliers', 'purchase_orders.supplier_id', '=', 'suppliers.id')
        ->join('stores', 'purchase_orders.store_id', '=', 'stores.id')
        ->select(
            'purchase_orders.*',
            'suppliers.description as supplier',
            'stores.storeName',
        )
        ->findOrFail($id);     
    
        return response()->json([
            'purchaseOrder' => $purchaseOrder
        ]);
    }

    public function purchaseOrderReceiveDetail($id)
    {
        $purchaseOrder = purchaseOrder::with(['purchaseOrderApproval' => function ($query) {
            $query->join('products', 'purchase_order_approvals.product_id', '=', 'products.id')
                  ->join('warehouse_stocked_items', 'purchase_order_approvals.warehouse_stocked_item_id', '=', 'warehouse_stocked_items.id')
                  ->select(
                      'purchase_order_approvals.*', 
                      'products.id as product_id',
                      'products.name as product_name',
                      'products.qtyPerSalesPresentation',
                    //   'products.qtyPerSalesPresentation',
                      'products.salesPresentation',
                      'products.presentation',
                      'products.CpricePack',
                      'products.SpricePack',
                      'products.SpriceSingle',
                      'products.batchNumber',
                      'products.expiryDate',
                      'warehouse_stocked_items.stock as warehouse_stock',
                  );
        }])
        ->join('suppliers', 'purchase_orders.supplier_id', '=', 'suppliers.id')
        ->join('stores', 'purchase_orders.store_id', '=', 'stores.id')
        ->select(
            'purchase_orders.*',
            'suppliers.description as supplier',
            'stores.storeName',
        )
        ->findOrFail($id);     
    
        return response()->json([
            'purchaseOrder' => $purchaseOrder
        ]);
    }
    
    

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\purchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function edit(purchaseOrder $purchaseOrder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\purchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $purchaseOrder = purchaseOrder::findOrFail($id);
        $purchaseOrder->update($request->all()); 

        return $purchaseOrder;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\purchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */

    //  PERMANENT DELETE
    public function delete(Request $request, $id){
        $product = purchaseOrder::findOrFail($id);
        $product->delete();
        
        return 204;
    }

    // SOFT DELETE
    public function softDelete($id){

        $softDelete = purchaseOrder::destroy($id);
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
        $softDeleted = purchaseOrder::onlyTrashed()->get();

        $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
        return response($response);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = purchaseOrder::onlyTrashed()->find($id);


        return $restore;
    }

    public function permanentDeleteSoftDeleted($id)
    {
        $deleteSoftDeletedPermanent = purchaseOrder::onlyTrashed()->find($id);

        return response($deleteSoftDeletedPermanent);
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

    // public function getPurchaseOrderReport() {
    //     $purchaseOrder = purchaseOrder::with(['purchaseOrderDetail' => function ($query) {
    //         $query->join('products', 'purchase_order_details.product_id', '=', 'products.id')
    //               ->select(
    //                   'purchase_order_details.*',
    //                 //   'products.id as product_id',
    //                   'products.name as product_name'
    //               );
    //     }])
    //     ->select('purchase_orders.*', 'stores.storeName as store_name')
    //     ->leftJoin('stores', 'purchase_orders.store_id', '=', 'stores.id')
    //     // ->where('purchase_orders.type', 'Requisition')
    //     ->get();
    
    //     return $purchaseOrder;
    // }

    // public function getPurchaseOrderReceiveReport() {

    //     $purchaseOrder = purchaseOrder::with(['purchaseOrderReceival' => function ($query) {
    //         $query->join('products', 'purchase_order_receivals.product_id', '=', 'products.id')
    //             // ->join('purchase_order_receivals', 'purchase_order_receivals.purchase_order_id', '=', 'purchase_order_details.id')
    //               ->select(
    //                   'purchase_order_receivals.*',
    //                   'products.name as product_name'
    //               );
    //     }])
    //     ->select('purchase_orders.*', 'stores.storeName as store_name')
    //     ->leftJoin('stores', 'purchase_orders.store_id', '=', 'stores.id')
    //     // ->where('requisitions.type', 'Requisition')
    //     ->where('purchase_orders.status', 'Received')
    //     ->get();
    
    //     return $purchaseOrder;
    // }

     public function getPurchaseOrderReport(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $storeId = $request->input('store_id');
        $status = $request->input('status'); // Add status filter

        $query = PurchaseOrder::with(['store', 'purchaseOrderDetail']);

        // Remove the hardcoded status condition
        // ->where('purchase_orders.status', 'completed')

        if ($storeId && $storeId !== 'All') {
            $query->where('purchase_orders.store_id', (int)$storeId);
        }

        if ($status && $status !== 'All') {
            $query->where('purchase_orders.status', $status);
        }

        if ($startDate && $endDate) {
            try {
                $start = Carbon::parse($startDate)->startOfDay();
                $end = Carbon::parse($endDate)->endOfDay();
                $query->whereBetween('purchase_orders.created_at', [$start, $end]);
            } catch (\Exception $e) {
                \Log::error('Date parsing error in getPurchaseOrderReport', [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $purchaseOrders = $query->orderBy('purchase_orders.created_at', 'desc')->get();

        // Transform the data to match frontend expectations
        return $purchaseOrders->map(function ($order) {
            return [
                'id' => $order->id,
                'poNumber' => $order->poNumber,
                'store_id' => $order->store_id,
                'store_name' => $order->store->storeName ?? 'N/A',
                'cashierName' => $order->cashierName ?? 'N/A',
                'status' => $order->status,
                'created_at' => $order->created_at,
                'updated_at' => $order->updated_at,
                'purchaseOrderDetail' => $order->purchaseOrderDetail ?? []
            ];
        });
    }

    public function getPurchaseOrderReceiveReport(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $storeId = $request->input('store_id');

        $query = PurchaseOrder::with(['store', 'purchaseOrderReceival'])
            ->where('purchase_orders.status', 'Received');

        if ($storeId && $storeId !== 'All') {
            $query->where('purchase_orders.store_id', (int)$storeId);
        }

        if ($startDate && $endDate) {
            try {
                $start = Carbon::parse($startDate)->startOfDay();
                $end = Carbon::parse($endDate)->endOfDay();
                $query->whereBetween('purchase_orders.created_at', [$start, $end]);
            } catch (\Exception $e) {
                \Log::error('Date parsing error in getPurchaseOrderReceiveReport', [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $purchaseOrders = $query->orderBy('purchase_orders.created_at', 'desc')->get();

        // Transform the data to match frontend expectations
        return $purchaseOrders->map(function ($order) {
            return [
                'id' => $order->id,
                'poNumber' => $order->poNumber,
                'store_id' => $order->store_id,
                'store_name' => $order->store->storeName ?? 'N/A', // Add store_name
                'cashierName' => $order->cashierName ?? 'N/A',
                'status' => $order->status,
                'created_at' => $order->created_at,
                'updated_at' => $order->updated_at,
                'purchaseOrderReceival' => $order->purchaseOrderReceival ?? []
            ];
        });
    }

    public function getPurchaseOrderDetailReport($id)
    {
        // Validate that ID is numeric and positive
        if (!is_numeric($id) || $id <= 0) {
            return response()->json(['error' => 'Invalid Purchase Order ID'], 400);
        }

        $purchaseOrderDetails = PurchaseOrderDetail::with(['purchaseOrder.store', 'product'])
            ->where('purchase_order_id', (int)$id)
            ->get();

        if ($purchaseOrderDetails->isEmpty()) {
            return response()->json(['error' => 'No purchase order details found'], 404);
        }

        $formattedDetails = $purchaseOrderDetails->map(function ($detail) {
            return [
                'purchase_order_detail' => $detail,
                'store_name' => $detail->purchaseOrder->store->storeName ?? null,
                'product_name' => $detail->product->name ?? null,
                'purchase_order' => $detail->purchaseOrder
            ];
        });

        return response()->json($formattedDetails);
    }

    public function getPurchaseOrderReceiveDetailReport($id)
    {
        // Validate that ID is numeric and positive
        if (!is_numeric($id) || $id <= 0) {
            return response()->json(['error' => 'Invalid Purchase Order ID'], 400);
        }

        try {
            $purchaseOrder = PurchaseOrder::with([
                'store', 
                'purchaseOrderReceival.product'
            ])
            ->where('purchase_orders.status', 'Received')
            ->where('purchase_orders.id', (int)$id)
            ->first();

            if (!$purchaseOrder) {
                return response()->json(['error' => 'Purchase order not found or not in Received status'], 404);
            }

            // Check if purchase_order_receival exists and is not null
            if ($purchaseOrder->purchaseOrderReceival && $purchaseOrder->purchaseOrderReceival->isNotEmpty()) {
                // Transform the data to include product names
                $purchaseOrder->purchaseOrderReceival->transform(function ($receival) {
                    if ($receival->product) {
                        $receival->product_name = $receival->product->name;
                        // Add other product fields as needed
                    } else {
                        $receival->product_name = 'Product Not Found';
                    }
                    return $receival;
                });
            }

            return response()->json($purchaseOrder);

        } catch (\Exception $e) {
            \Log::error('Purchase Order Receive Report Error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Server error retrieving purchase order receive details',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
}

