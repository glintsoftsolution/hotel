<?php

namespace App\Http\Controllers;

use App\servicePlace;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServicePlaceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return servicePlace::All();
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
        return servicePlace::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\servicePlace  $servicePlace
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return servicePlace::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\servicePlace  $servicePlace
     * @return \Illuminate\Http\Response
     */
    public function edit(servicePlace $servicePlace)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\servicePlace  $servicePlace
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $servicePlace = servicePlace::findOrFail($id);
        $servicePlace->update($request->all()); 
        return $servicePlace;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\servicePlace  $servicePlace
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $servicePlace = servicePlace::findOrFail($id);
        $servicePlace->delete();

        return 204;
       }
}