<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\markup;

class MarkupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return markup::All();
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
        return markup::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\markup  $markup
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return markup::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\markup  $markup
     * @return \Illuminate\Http\Response
     */
    public function edit(markup $markup)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\markup  $markup
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $markup = markup::findOrFail($id);
        $markup->update($request->all()); 
        return $markup;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\markup  $markup
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $markup = markup::findOrFail($id);
        $markup->delete();

        return 204;
       }
}