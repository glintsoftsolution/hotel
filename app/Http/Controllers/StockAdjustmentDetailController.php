<?php

namespace App\Http\Controllers;

use App\stockAdjustmentDetail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StockAdjustmentDetailController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return stockAdjustmentDetail::All();
    }

    public function unapprovedAdjustments()
    {
       $unapprovedAdjustments = stockAdjustmentDetail::where('isApproved', '=', 'No')
       ->orderBy('adjustmentsCode')
       ->get();

       return $unapprovedAdjustments;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function lastAdjustedItem()
    {
        $lastAdjustedItem = stockAdjustmentDetail::select()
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
    public function store(Request $request)
    {
        return stockAdjustmentDetail::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\stockAdjustmentDetail  $stockAdjustmentDetail
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return stockAdjustmentDetail::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\stockAdjustmentDetail  $stockAdjustmentDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(stockAdjustmentDetail $stockAdjustmentDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\stockAdjustmentDetail  $stockAdjustmentDetail
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $stockAdjustmentDetail = stockAdjustmentDetail::findOrFail($id);
        $stockAdjustmentDetail->update($request->all()); 
        return $stockAdjustmentDetail;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\stockAdjustmentDetail  $stockAdjustmentDetail
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $stockAdjustmentDetail = stockAdjustmentDetail::findOrFail($id);
        $stockAdjustmentDetail->delete();

        return 204;
       }
}