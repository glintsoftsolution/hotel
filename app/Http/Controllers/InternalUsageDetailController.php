<?php

namespace App\Http\Controllers;

use App\internalUsageDetail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InternalUsageDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return internalUsageDetail::All();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return internalUsageDetail::create($request->all());
    }

    // public function saveBulkItemUsageDetails(Request $request)
    // {
    //     $orderDetails = $request->input('orderDetails'); // Array containing order details

    //     foreach ($orderDetails as $details) {
    //         // Assuming 'id' is the primary key of your OrderDetail model
    //         $id = $details['id'] ?? null;

    //         // Use updateOrInsert to save or update based on the 'id' field
    //         internalUsageDetail::updateOrInsert(['id' => $id], $details);
    //     }
    // }

    public function saveBulkItemUsageDetails(Request $request)
    {
        $internalUsageDetails = $request->input('internalUsageDetail'); // Array containing order details
    
        // Check if $internalUsageDetails is an array
        if (!is_array($internalUsageDetails)) {
            return response()->json(['error' => 'Invalid input format.'], 400);
        }
    
        foreach ($internalUsageDetails as $details) {
            $id = $details['stocked_item_id'] ?? null;
    
            if ($id) {
                $details['updated_at'] = now();
            } else {
                $details['created_at'] = now();
                $details['updated_at'] = now();
            }
            internalUsageDetail::updateOrInsert(['id' => $id], $details);
        }
    
        return response()->json(['success' => 'Details saved successfully.'], 200);
    }   
    
    
    /**
     * Display the specified resource.
     *
     * @param  \App\internalUsageDetail  $internalUsageDetail
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return internalUsageDetail::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\internalUsageDetail  $internalUsageDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(internalUsageDetail $internalUsageDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\internalUsageDetail  $internalUsageDetail
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $internalUsageDetail = internalUsageDetail::findOrFail($id);
        $internalUsageDetail->update($request->all()); 
        return $internalUsageDetail;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\internalUsageDetail  $internalUsageDetail
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $internalUsageDetail = internalUsageDetail::findOrFail($id);
        $internalUsageDetail->delete();

        return 204;
       }

        // SOFT DELETE
    public function softDelete($id){

        $softDelete = internalUsageDetail::destroy($id);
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
        $softDeleted = internalUsageDetail::onlyTrashed()->get();

        $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
        return response($response);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = internalUsageDetail::onlyTrashed()->find($id);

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
        $deleteSoftDeletedPermanent = internalUsageDetail::onlyTrashed()->find($id);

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

