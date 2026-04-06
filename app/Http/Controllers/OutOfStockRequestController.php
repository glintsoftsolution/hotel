<?php

namespace App\Http\Controllers;

use App\outOfStockRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OutOfStockRequestController extends Controller
{
    public function index()
    {
        return outOfStockRequest::All();
    }


    //pendingRequest
    public function pendingRequest()
    {
        $pendingRequest = outOfStockRequest::select()
        ->where('status', '=', 'pending')
        ->get();
        
        return $pendingRequest;
    }

    // completedRequest
    public function completedRequest()
    {
        $completedRequest = outOfStockRequest::select()
        ->where('status', '=', 'completed')
        ->get();
        
        return $completedRequest;
    }

    public function inactiveOutOfStockRequest()
    {
        $outOfStockRequest = outOfStockRequest::select()
        ->where('available', '=', 0)
        ->whereDate('expiryDate', '<=', Carbon::today())
        ->get();
        
        return $outOfStockRequest;
    }

    // public function outOfStockRequestId(Request $request) 
    // {
    //     $outOfStockRequest = outOfStockRequest::whereIn('id', $request->outOfStockRequest)->get();

    //     return Response::json($store);
    // }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function lastOutOfStockRequestCreated()
    {
        $lastOutOfStockRequestCreated = outOfStockRequest::select()
        ->Limit(1)
        ->orderByDesc('created_at')
        ->get();
        
        return $lastOutOfStockRequestCreated;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
        {
            return outOfStockRequest::create($request->all());
        }

    /**
     * Display the specified resource.
     *
     * @param  \App\outOfStockRequest  $outOfStockRequest
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return outOfStockRequest::findOrFail($id);
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\outOfStockRequest  $outOfStockRequest
     * @return \Illuminate\Http\Response
     */
    public function edit(outOfStockRequest $outOfStockRequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\outOfStockRequest  $outOfStockRequest
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $outOfStockRequest = outOfStockRequest::findOrFail($id);
        $outOfStockRequest->update($request->all()); 
        return $outOfStockRequest;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\outOfStockRequest  $outOfStockRequest
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $outOfStockRequest = outOfStockRequest::findOrFail($id);
        $outOfStockRequest->delete();

        return 204;
    }

    // SOFT DELETE
    public function softDelete($id){

    $softDelete = outOfStockRequest::destroy($id);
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
    $softDeleted = outOfStockRequest::onlyTrashed()->get();

    $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
    return response($response);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

    $restore = outOfStockRequest::onlyTrashed()->find($id);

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
    $deleteSoftDeletedPermanent = outOfStockRequest::onlyTrashed()->find($id);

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
