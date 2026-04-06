<?php

namespace App\Http\Controllers;

use App\purchaseOrderDetail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PurchaseOrderDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return purchaseOrderDetail::All();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
        return purchaseOrderDetail::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\purchaseOrderDetail  $purchaseOrderDetail
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return purchaseOrderDetail::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\purchaseOrderDetail  $purchaseOrderDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(purchaseOrderDetail $purchaseOrderDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\purchaseOrderDetail  $purchaseOrderDetail
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $purchaseOrderDetail = purchaseOrderDetail::findOrFail($id);
        $purchaseOrderDetail->update($request->all()); 
        return $purchaseOrderDetail;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\purchaseOrderDetail  $purchaseOrderDetail
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $purchaseOrderDetail = purchaseOrderDetail::findOrFail($id);
        $purchaseOrderDetail->delete();

        return 204;
       }
}