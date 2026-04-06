<?php

namespace App\Http\Controllers;

use App\productPricing;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProductPricingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

public function index()
{
    return productPricing::All();
}

public function productPricingId()
{
    $record = productPricing::select('id')
    ->orderBy('created_at','desc')
    // ->withTrashed()
    ->first();

    $id = $record ? $record->id : '0';   

    return $id + 1;
}

public function activeStores()
{
    $productPricing = productPricing::select()
    ->where('available', '=', 1)
    ->whereDate('expiryDate', '>=', Carbon::today())
    ->get();
    
    return $productPricing;
}

public function inactiveProductPricing()
{
    $productPricing = productPricing::select()
    ->where('available', '=', 0)
    ->whereDate('expiryDate', '<=', Carbon::today())
    ->get();
    
    return $productPricing;
}

// public function productPricingId(Request $request) 
// {
//     $productPricing = productPricing::whereIn('id', $request->productPricing)->get();

//     return Response::json($store);
// }


/**
 * Show the form for creating a new resource.
 *
 * @return \Illuminate\Http\Response
 */
public function lastProductPricingCreated()
{
    $lastProductPricingCreated = productPricing::select()
    ->Limit(1)
    ->orderByDesc('created_at')
    ->get();
    
    return $lastProductPricingCreated;
}

/**
 * Store a newly created resource in storage.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return \Illuminate\Http\Response
 */

public function store(Request $request)
    {
        return productPricing::create($request->all());
    }

/**
 * Display the specified resource.
 *
 * @param  \App\productPricing  $productPricing
 * @return \Illuminate\Http\Response
 */
public function show($id)
{
    return productPricing::findOrFail($id);
}


/**
 * Show the form for editing the specified resource.
 *
 * @param  \App\productPricing  $productPricing
 * @return \Illuminate\Http\Response
 */
public function edit(productPricing $productPricing)
{
    //
}

/**
 * Update the specified resource in storage.
 *
 * @param  \Illuminate\Http\Request  $request
 * @param  \App\productPricing  $productPricing
 * @return \Illuminate\Http\Response
 */
public function update(Request $request, $id)
{
    $productPricing = productPricing::findOrFail($id);
    $productPricing->update($request->all()); 
    return $productPricing;
}

/**
 * Remove the specified resource from storage.
 *
 * @param  \App\productPricing  $productPricing
 * @return \Illuminate\Http\Response
 */
public function delete(Request $request, $id){
    $productPricing = productPricing::findOrFail($id);
    $productPricing->delete();

    return 204;
}

// SOFT DELETE
public function softDelete($id){

$softDelete = productPricing::destroy($id);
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
$softDeleted = productPricing::onlyTrashed()->get();

$response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
return response($response);
}


// RESTORE SOFT DELETED ITEMS
public function restore($id){

$restore = productPricing::onlyTrashed()->find($id);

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
$deleteSoftDeletedPermanent = productPricing::onlyTrashed()->find($id);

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
