<?php

namespace App\Http\Controllers;

use App\preparation;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PreparationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
    //     return Preparation::All();
    // }

    public function index()
    {
        // return Product::All()

        $allPreparation = Preparation::select()
        ->orderBy('name')
        ->get();

        return $allPreparation;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */    public function activePreparation()
    {
        $activePreparation = Preparation::where('status', '=', 'Active')
        ->orderBy('name')
        ->get();

        return $activePreparation;
    }

    public function categoriesId(Request $request) 
    {
        $categoriesId = Preparation::whereIn('id', $request->products)
        ->get();

        return Response::json($categoriesId);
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
        return Preparation::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Preparation  $Preparation
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return Preparation::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\preparation  $Preparation
     * @return \Illuminate\Http\Response
     */
    public function edit(preparation $preparation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\preparation  $preparation
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $preparation = Preparation::findOrFail($id);
        $preparation->update($request->all()); 
        return $preparation;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\preparation  $preparation
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $preparation = Preparation::findOrFail($id);
        $preparation->delete();

        return 204;
       }

     // SOFT DELETE
     public function softDelete($id){

        $softDelete = Preparation::destroy($id);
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
        $softDeleted = Preparation::onlyTrashed()->get();

        $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
        return response($response);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = Preparation::onlyTrashed()->find($id);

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
        $deleteSoftDeletedPermanent = Preparation::onlyTrashed()->find($id);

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
