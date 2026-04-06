<?php

namespace App\Http\Controllers;

use App\itemType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ItemTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return itemType::All();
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
        return itemType::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\itemType  $itemType
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return itemType::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\itemType  $itemType
     * @return \Illuminate\Http\Response
     */
    public function edit(itemType $itemType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\itemType  $itemType
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $itemType = itemType::findOrFail($id);
        $itemType->update($request->all()); 
        return $itemType;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\itemType  $itemType
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $itemType = itemType::findOrFail($id);
        $itemType->delete();

        return 204;
       }

       // SOFT DELETE
     public function softDelete($id){

        $softDelete = itemType::destroy($id);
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
        $softDeleted = itemType::onlyTrashed()->get();

        $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
        return response($response);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = itemType::onlyTrashed()->find($id);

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
        $deleteSoftDeletedPermanent = itemType::onlyTrashed()->find($id);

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
