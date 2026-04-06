<?php

namespace App\Http\Controllers;

use App\addToSetup;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AddToSetupController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return addToSetup::All();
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
        return addToSetup::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\addToSetup  $addToSetup
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return addToSetup::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\addToSetup  $addToSetup
     * @return \Illuminate\Http\Response
     */
    public function edit(addToSetup $addToSetup)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\addToSetup  $addToSetup
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $addToSetup = addToSetup::findOrFail($id);
        $addToSetup->update($request->all()); 
        return $addToSetup;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\addToSetup  $addToSetup
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $addToSetup = addToSetup::findOrFail($id);
        $addToSetup->delete();

        return 204;
    }
}