<?php

namespace App\Http\Controllers;

use App\purchaseOrderRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PurchaseOrderRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return PurchaseOrderRequest::All();
    }


    public function PurchaseOrderRequestNo()
    {
        $PurchaseOrderRequestNo = PurchaseOrderRequest::withTrashed()
        ->whereDate('created_at', Carbon::today())
        ->orderByDesc('created_at')
        ->get();;

        return $PurchaseOrderRequestNo;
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
        return PurchaseOrderRequest::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\PurchaseOrderRequest  $PurchaseOrderRequest
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return PurchaseOrderRequest::findOrFail($id);
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\PurchaseOrderRequest  $PurchaseOrderRequest
     * @return \Illuminate\Http\Response
     */
    public function edit(PurchaseOrderRequest $PurchaseOrderRequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\PurchaseOrderRequest  $PurchaseOrderRequest
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $PurchaseOrderRequest = PurchaseOrderRequest::findOrFail($id);
        $PurchaseOrderRequest->update($request->all()); 
        return $PurchaseOrderRequest;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\PurchaseOrderRequest  $PurchaseOrderRequest
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $PurchaseOrderRequest = PurchaseOrderRequest::findOrFail($id);
        $PurchaseOrderRequest->delete();

        return 204;
    }
}
