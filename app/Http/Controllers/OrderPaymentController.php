<?php

namespace App\Http\Controllers;

use App\orderPayment;
use App\order;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OrderPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return orderPayment::All();
    }

    public function paymentWithOrder() {
        $orderItems = orderPayment::with('PurchaseOrder')
        // ->orderBy('created_at', 'desc')
        ->get();

        return $orderItems;
    }

    // GET UNIQUE NUMBER
    public function orderPaymentId()
    {
        $record = orderPayment::select('id')
        ->orderBy('created_at','desc')
        ->withTrashed()
        ->first();

        $id = $record ? $record->id : '0';   

        return $id + 1;
    }
    

    public function unapprovedPayments()
    {
       $unapprovedPayments = orderPayment::where('isApproved', '=', 0)
       ->orderBy('poNumber')
       ->get();

       return $unapprovedPayments;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function purchasePaymentNo()
    {
        $purchasePaymentNo = orderPayment::withTrashed()
        ->whereDate('created_at', Carbon::today())
        ->orderByDesc('created_at')
        ->get();;

        return $purchasePaymentNo;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    
    public function store(Request $request)
    {
        return orderPayment::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\orderPayment  $orderPayment
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return orderPayment::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\orderPayment  $orderPayment
     * @return \Illuminate\Http\Response
     */
    public function edit(orderPayment $orderPayment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\orderPayment  $orderPayment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $orderPayment = orderPayment::findOrFail($id);
        $orderPayment->update($request->all()); 

        return $orderPayment;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\orderPayment  $orderPayment
     * @return \Illuminate\Http\Response
     */

    //  PERMANENT DELETE
    public function delete(Request $request, $id){
        $product = orderPayment::findOrFail($id);
        $product->delete();
        
        return 204;
    }

    // SOFT DELETE
    public function softDelete($id){

        $softDelete = orderPayment::destroy($id);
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
        $softDeleted = orderPayment::onlyTrashed()->get();

        $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
        return response($response);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = orderPayment::onlyTrashed()->find($id);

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
        $deleteSoftDeletedPermanent = orderPayment::onlyTrashed()->find($id);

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

