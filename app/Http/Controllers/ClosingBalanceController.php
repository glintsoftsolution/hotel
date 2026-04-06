<?php

namespace App\Http\Controllers;

use App\closingBalance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClosingBalanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return closingBalance::All();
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
        return closingBalance::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\closingBalance  $closingBalance
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return closingBalance::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\closingBalance  $closingBalance
     * @return \Illuminate\Http\Response
     */
    public function edit(closingBalance $closingBalance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\closingBalance  $closingBalance
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $closingBalance = closingBalance::findOrFail($id);
        $closingBalance->update($request->all()); 
        return $closingBalance;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\closingBalance  $closingBalance
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $closingBalance = closingBalance::findOrFail($id);
        $closingBalance->delete();

        return 204;
       }
}