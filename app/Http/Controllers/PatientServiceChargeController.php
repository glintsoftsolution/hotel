<?php

namespace App\Http\Controllers;

use App\patientServiceCharge;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PatientServiceChargeController extends Controller
{
    public function index()
    {
        $allPatientServiceCharge = PatientServiceCharge::select()
        ->orderBy('name')
        ->get();

        return $allPatientServiceCharge;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */    public function activePatientServiceCharge()
    {
        $activePatientServiceCharge = PatientServiceCharge::where('status', '=', 'Active')
        ->orderBy('name')
        ->get();

        return $activePatientServiceCharge;
    }

    public function categoriesId(Request $request) 
    {
        $categoriesId = Product::whereIn('id', $request->products)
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
        return PatientServiceCharge::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\PatientServiceCharge  $PatientServiceCharge
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return PatientServiceCharge::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\PatientServiceCharge  $PatientServiceCharge
     * @return \Illuminate\Http\Response
     */
    public function edit(PatientServiceCharge $PatientServiceCharge)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\PatientServiceCharge  $PatientServiceCharge
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $PatientServiceCharge = PatientServiceCharge::findOrFail($id);
        $PatientServiceCharge->update($request->all()); 

        return $PatientServiceCharge;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\PatientServiceCharge  $PatientServiceCharge
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $PatientServiceCharge = PatientServiceCharge::findOrFail($id);
        $PatientServiceCharge->delete();

        return 204;
       }

     // SOFT DELETE
     public function softDelete($id){

        $softDelete = PatientServiceCharge::destroy($id);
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
        $softDeleted = PatientServiceCharge::onlyTrashed()->get();

        $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
        return response($response);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = PatientServiceCharge::onlyTrashed()->find($id);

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
        $deleteSoftDeletedPermanent = PatientServiceCharge::onlyTrashed()->find($id);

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
