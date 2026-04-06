<?php

namespace App\Http\Controllers;

use App\setup;
use Illuminate\Http\Request;

class SetupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return setup::All();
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
        return setup::create($request->all());
    }
    
    /**
     * Display the specified resource.
     *
     * @param  \App\setup  $setup
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return setup::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\setup  $setup
     * @return \Illuminate\Http\Response
     */
    public function edit(setup $setup)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\setup  $setup
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $setup = setup::findOrFail($id);
        $setup->update($request->all()); 
        
        return $setup;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\setup  $setup
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $setup = Setup::findOrFail($id);
        $setup->delete();

        return 204;
       }

    }
