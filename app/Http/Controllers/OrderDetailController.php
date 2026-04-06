<?php

namespace App\Http\Controllers;

use App\orderDetail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return orderDetail::All();
    }

    public function activeorderDetail()
    {
       $activeorderDetail = orderDetail::where('action', '=', 'active')
       ->get();

       return $activeorderDetail;
    }

    public function topSales()
    {
        $topSales = DB::table('order_Details')
        ->join('products', 'products.id', '=', 'order_details.product_id')
        // ->Limit(10)
        ->get(['order_details.*', 'products.category' ]);

        return $topSales;
    }

    public function commonlySoldItem()
    {
        $topSales = DB::table('order_Details')
        ->join('products', 'products.id', '=', 'order_details.product_id')
        // ->Limit(14)
        ->get([
            'order_details.*', 
            'products.id', 
            'products.name', 
            'products.category',
            'products.salesPresentation',
            'products.SpriceSingle',
            'products.CpriceSingle',
            // 'products.stock',
            'products.miniStockLevel',
            'products.expire',
            'products.expiryDate',
        ]);

        return $topSales;
    }

    // public function topTwentySales()
    // {
    //     $topSales = DB::table('order_Details')
    //     ->join('products', 'products.id', '=', 'order_details.product_id')
    //     ->Limit(20)
    //     ->get(['order_details.*', 'products.category' ]);

    //     return $topSales;
    // }

    // public function orderDetailList()
    // {
    //     $orderDetail = orderDetail::join('orders', 'orderDetail.id', '=', 'orders.order_id')
    //     // ->where('order.created_at', Carbon::today())       
    //     ->get();

    //     return $orderDetail;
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
        return orderDetail::create($request->all());
    }

    // Save Bulk Order Details
    // public function saveBulkOrderDetails(Request $request)
    // {
    //     $orderDetails = $request->input('orderDetails'); // Array containing order details
    
    //     OrderDetail::insert($orderDetails);
    // }
    
    public function saveBulkOrderDetails(Request $request)
    {
        $orderDetails = $request->input('orderDetails'); // Array containing order details
    
        foreach ($orderDetails as $details) {

            $id = $details['id'] ?? null;
    
            if ($id) {
                // Updating an existing record
                $details['updated_at'] = now();
            } else {
                // Creating a new record
                $details['created_at'] = now();
                $details['updated_at'] = now();
            }
    
            // Use updateOrInsert to save or update based on the 'id' field
            OrderDetail::updateOrInsert(['id' => $id], $details);
        }
    }
    


    public function storeDetail(Request $request)
    {
        $orderID = ($request->all());
        $test = orderDetail::where('orderID', $orderID->orderID)->get();
        if (is_null($test)) {

            return response()->json([
                'success' => false,
                'message' => 'Same Order_ID is already in the DBS'
            ]);
        } else {

            $orderDetail = orderDetail::create([$this->validateRequest()]);

            return response()->json([
                'success' => true,
                'message' => 'Data has been created successfully.',
                'data' => $orderDetail
            ]);
        }
    }

    private function validateRequest()
    {
        return request()->validate([
            'orderID' => 'required',
            'name' => 'required',
            'SpriceSingle' => 'required',
            'leastIssueQty' => 'required',
            'stock' => 'required',
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\orderDetail  $orderDetail
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return orderDetail::findOrFail($id);
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\orderDetail  $orderDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(orderDetail $orderDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\orderDetail  $orderDetail
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $orderDetail = orderDetail::findOrFail($id);
        $orderDetail->update($request->all()); 
        return $orderDetail;
    }

    public function orderDetailOrder(Request $request, $order_id)
    {
        $orderDetail = orderDetail::findOrFail($order_id);
        $orderDetail->update($request->all()); 
        
        return $orderDetail;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\orderDetail  $orderDetail
     * @return \Illuminate\Http\Response
     */
    // public function delete(Request $request, $id){
    //     $orderDetail = orderDetail::findOrFail($id);
    //     $orderDetail->delete();

    //     return 204;
    //    }

    public function delete()
    {
        $this->orderDetail()->delete();
        return parent::delete();
    }

 // SOFT DELETE
    public function softDelete($id){

        $softDelete = orderDetail::destroy($id);
        if ($softDelete) {
            $response = $this->successfulMessage(200, 'Archived Successfully', true,0, $softDelete);
        } else {

            $response = $this->notFoundMessage();
        }
        return response($response);
    }

    public function softDeleteByOrderId($id){
        $softDelete = orderDetail::destroy($id);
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
    //     $softDeleted = orderDetail::onlyTrashed()->get();

    //     $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
    //     return response($response);
    // }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = orderDetail::onlyTrashed()->find($id);

        if (!is_null($restore)) {

            $restore->restore();
            $response = $this->successfulMessage(200, 'Successfully restored', true, $restore->count(), $restore);
        } else {

            return response($response);
        }
        return response($response);
    }

    //  PERMANENT DELETE
    public function permanentDeleteSoftDeleted($id)
    {
        $deleteSoftDeletedPermanent = orderDetail::onlyTrashed()->find($id);

        if (!is_null($deleteSoftDeletedPermanent)) {

            $deleteSoftDeletedPermanent->forceDelete();
            $response = $this->successfulMessage(200, 'Successfully deleted', true, 0, $deleteSoftDeletedPermanent);
        } else {

            return response($response);
        }
        return response($response);
    }

    //returns both non-deleted and softDeleted
    public function OrderDetailWithSoftDelete()
    {

        $notesWithSoftDelete = orderDetail::withTrashed()->get();
        $response = $this->successfulMessage(200, 'Successfully', true, $notesWithSoftDelete->count(), $notesWithSoftDelete);
        return response($response);

    }


    // MESSAGE
    private function notFoundMessage()
    {
        return [
            'code' => 404,
            'message' => 'Product not found',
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
