<?php

namespace App\Http\Controllers;

use App\permission;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return permission::All();
    }

        /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function authPermission($id)
    {
        return permission::find($id);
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
        return permission::create($request->all());

        // $permission = new Permission();
        // $permission->user_id = $request->user_id;
        // $permission->read = $request->read;
        // $permission->write = $request->write;
        // $permission->delete = $request->delete;
        // $permission->user()->associate($user);
        // $permission->save();
      

        // return $permission;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\permission  $permission
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return permission::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\permission  $permission
     * @return \Illuminate\Http\Response
     */
    public function edit(permission $permission)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\permission  $permission
     * @return \Illuminate\Http\Response
     */
    // public function update(Request $request, $id)
    // {
    //     $permission = permission::findOrFail($id);
    //     $permission->update($request->all()); 
    //     return $permission;
    // }

    public function update(Request $request, $id)
    {
        $data = $request->all();
    
        $record = permission::find($id);
    
        if ($record) {
            $record->update($data);
        } else {
            permission::create($data);
        }
    
        return response()->json(['message' => 'Record saved or updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\permission  $permission
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $permission = permission::findOrFail($id);
        $permission->delete();

        return 204;
       }
}
