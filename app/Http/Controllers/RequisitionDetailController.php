<?php

namespace App\Http\Controllers;

use App\requisitionDetail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RequisitionDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return requisitionDetail::All();
    }

        /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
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
        return requisitionDetail::create($request->all());
    }

    public function saveBulkItemRequisitionDetail(Request $request)
    {
        $orderDetails = $request->input('orderDetails'); // Array containing order details

        foreach ($orderDetails as $details) {
            // Assuming 'id' is the primary key of your OrderDetail model
            $id = $details['id'] ?? null;

            // Use updateOrInsert to save or update based on the 'id' field
            requisitionDetail::updateOrInsert(['id' => $id], $details);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\requisitionDetail  $requisitionDetail
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return requisitionDetail::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\requisitionDetail  $requisitionDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(requisitionDetail $requisitionDetail)
    {
        //
    }


    public function update(Request $request, $id)
    {
        $data = $request->all();
    
        $record = requisitionDetail::find($id);
    
        if ($record) {
            $record->update($data);
        } else {
            requisitionDetail::create($data);
        }
    
        return response()->json(['message' => 'Record saved or updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\requisitionDetail  $requisitionDetail
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $requisitionDetail = requisitionDetail::findOrFail($id);
        $requisitionDetail->delete();

        return 204;
       }
}
