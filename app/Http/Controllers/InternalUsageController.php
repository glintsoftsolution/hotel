<?php

namespace App\Http\Controllers;

use App\internalUsage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InternalUsageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // return internalUsage::All();

        $internalUsage = internalUsage::with('internalUsageDetail')
        // ->whereDate('created_at', Carbon::today())
        // ->orderBy('created_at', 'desc')
        ->get();

        return $internalUsage;
    }

    // GET UNIQUE NUMBER
    public function getUsageId()
    {
        $record = internalUsage::select('id')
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
    public function lastItemUsed()
    {
        $lastItemUsed = internalUsage::withTrashed()
        ->whereDate('created_at', Carbon::today())
        ->orderByDesc('created_at')
        ->get();;

        return $lastItemUsed;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return internalUsage::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\internalUsage  $internalUsage
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return internalUsage::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\internalUsage  $internalUsage
     * @return \Illuminate\Http\Response
     */
    public function edit(internalUsage $internalUsage)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\internalUsage  $internalUsage
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $internalUsage = internalUsage::findOrFail($id);
        $internalUsage->update($request->all()); 
        return $internalUsage;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\internalUsage  $internalUsage
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $internalUsage = internalUsage::findOrFail($id);
        $internalUsage->delete();

        return 204;
       }

        // SOFT DELETE
    public function softDelete($id){

        $softDelete = internalUsage::destroy($id);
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
        $softDeleted = internalUsage::onlyTrashed()->get();

        $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
        return response($response);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = internalUsage::onlyTrashed()->find($id);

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
        $deleteSoftDeletedPermanent = internalUsage::onlyTrashed()->find($id);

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

