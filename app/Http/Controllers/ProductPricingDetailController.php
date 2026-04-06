<?php

namespace App\Http\Controllers;

use App\productPricingDetail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductPricingDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return productPricingDetail::All();
    }

    public function unapprovedAdjustments()
    {
       $unapprovedAdjustments = productPricingDetail::where('isApproved', '=', 'No')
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
        $lastAdjustedItem = productPricingDetail::select()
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
        return productPricingDetail::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\productPricingDetail  $productPricingDetail
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return productPricingDetail::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\productPricingDetail  $productPricingDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(productPricingDetail $productPricingDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\productPricingDetail  $productPricingDetail
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $productPricingDetail = productPricingDetail::findOrFail($id);
        $productPricingDetail->update($request->all()); 
        return $productPricingDetail;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\productPricingDetail  $productPricingDetail
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $productPricingDetail = productPricingDetail::findOrFail($id);
        $productPricingDetail->delete();

        return 204;
       }
}