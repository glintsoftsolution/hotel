<?php

namespace App\Http\Controllers;

use App\loginLog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginLogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $loginLog = loginLog::join('users', 'users.id', '=', 'login_logs.user_id')
        ->orderBy('created_at', 'desc')   
        ->select('login_logs.*','users.FullName','users.userRole')     
        ->get();

        return $loginLog;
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
        return loginLog::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\loginLog  $loginLog
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return loginLog::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\loginLog  $loginLog
     * @return \Illuminate\Http\Response
     */
    public function edit(loginLog $loginLog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\loginLog  $loginLog
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $loginLog = loginLog::findOrFail($id);
        $loginLog->update($request->all()); 
        return $loginLog;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\loginLog  $loginLog
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $loginLog = loginLog::findOrFail($id);
        $loginLog->delete();

        return 204;
       }
}