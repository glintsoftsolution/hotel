<?php

namespace App\Http\Controllers;

use App\companyInfo;
use Illuminate\Http\Request;

class CompanyInfoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
    //     return cache()->remember('company_info', 3600, function () {
    //         return companyInfo::select('companyName', 'companyType')->first();
    //     });
    // }


    public function index()
    {
        return companyInfo::All();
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
        return companyInfo::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\companyInfo  $companyInfo
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return companyInfo::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\companyInfo  $companyInfo
     * @return \Illuminate\Http\Response
     */
    public function edit(companyInfo $companyInfo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\companyInfo  $companyInfo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $companyInfo = companyInfo::findOrFail($id);
        $companyInfo->update($request->all()); 
        
        return $companyInfo;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\companyInfo  $companyInfo
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $companyInfo = companyInfo::findOrFail($id);
        $companyInfo->delete();

        return 204;
    }
}
