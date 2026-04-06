<?php

namespace App\Http\Controllers;

use App\vat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VatController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return vat::All();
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
        return vat::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\vat  $vat
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return vat::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\vat  $vat
     * @return \Illuminate\Http\Response
     */
    public function edit(vat $vat)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\vat  $vat
     * @return \Illuminate\Http\Response
     */
    // public function update(Request $request, $id)
    // {
    //     $vat = vat::findOrFail($id);
    //     $vat->update($request->all()); 
    //     return $vat;
    // }

    public function update(Request $request, $id)
    {
        $data = $request->all();
    
        $record = vat::find($id);
    
        if ($record) {
            $record->update($data);
        } else {
            vat::create($data);
        }
    
        return response()->json(['message' => 'Record saved or updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\vat  $vat
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $vat = vat::findOrFail($id);
        $vat->delete();

        return 204;
       }
}