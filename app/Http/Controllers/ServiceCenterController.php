<?php

namespace App\Http\Controllers;

use App\serviceCenter;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiceCenterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return serviceCenter::All();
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
        return serviceCenter::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\serviceCenter  $serviceCenter
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return serviceCenter::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\serviceCenter  $serviceCenter
     * @return \Illuminate\Http\Response
     */
    public function edit(serviceCenter $serviceCenter)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\serviceCenter  $serviceCenter
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $serviceCenter = serviceCenter::findOrFail($id);
        $serviceCenter->update($request->all()); 
        return $serviceCenter;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\serviceCenter  $serviceCenter
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $serviceCenter = serviceCenter::findOrFail($id);
        $serviceCenter->delete();

        return 204;
       }
}