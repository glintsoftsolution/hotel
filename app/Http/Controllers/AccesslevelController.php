<?php

namespace App\Http\Controllers;

use App\accesslevel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccesslevelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return accesslevel::All();
    }

    public function authAccess($id)
    {
        return accesslevel::find($id);
    }

    // where('user_id', Auth::user()->id)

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
        return accesslevel::create($request->all());
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\accesslevel  $accesslevel
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return accesslevel::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\accesslevel  $accesslevel
     * @return \Illuminate\Http\Response
     */
    public function edit(accesslevel $accesslevel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\accesslevel  $accesslevel
     * @return \Illuminate\Http\Response
     */
    // public function update(Request $request, $id)
    // {
    //     $accesslevel = accesslevel::findOrFail($id);
    //     $accesslevel->update($request->all()); 
    //     return $accesslevel;
    // }

    public function update(Request $request, $id)
    {
        $data = $request->all();
    
        $record = accesslevel::find($id);
    
        if ($record) {
            $record->update($data);
        } else {
            accesslevel::create($data);
        }
    
        return response()->json(['message' => 'Record saved or updated successfully']);
    }
    

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\accesslevel  $accesslevel
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $accesslevel = accesslevel::findOrFail($id);
        $accesslevel->delete();

        return 204;
       }
}