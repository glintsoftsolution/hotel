<?php

namespace App\Http\Controllers;

use App\utility;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UtilityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response()->json(Utility::all());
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
        $validated = $request->validate([
            'name' => 'required|unique:utilities',
            'description' => '',
            'createdBy' => 'required',
        ]);

        $utility = Utility::create($validated);

        return response()->json($utility, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\utility  $utility
     * @return \Illuminate\Http\Response
     */
     public function show($id)
    {
        $utility = Utility::findOrFail($id);
        return response()->json($utility);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\utility  $utility
     * @return \Illuminate\Http\Response
     */
    public function edit(utility $utility)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\utility  $utility
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $utility = Utility::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|unique:utilities,name,' . $id,
            'description' => 'required',
            'createdBy' => 'required',
        ]);

        $utility->update($validated);

        return response()->json($utility);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\utility  $utility
     * @return \Illuminate\Http\Response
     */
     public function delete(Request $request, $id){
        $product = note::findOrFail($id);
        $product->delete();
        
        return 204;
    }
}
