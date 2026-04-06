<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Presentation;

class PresentationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
    //     return Presentation::All();
    // }

    public function index()
    {
        // return Product::All()

        $allPresentation = Presentation::select()
        ->orderBy('description')
        ->get();

        return $allPresentation;
    }

    public function countPresentation()
    {
        $allPresentation = Presentation::select()
        ->count();

        return $allPresentation;
    }

    public function activePresentation()
    {
       $activePresentation = Presentation::where('action', '=', 'active')
       ->orderBy('description')
       ->get();

       return $activePresentation;
    }

    // public function presentationsId(Request $request) 
    // {
    //     $presentations = presentation::whereIn('id', $request->presentations)->get();

    //     return Response::json($presentations);
    // }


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
        return Presentation::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\presentation  $presentation
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return Presentation::findOrFail($id);
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\presentation  $presentation
     * @return \Illuminate\Http\Response
     */
    public function edit(presentation $presentation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\presentation  $presentation
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $presentation = Presentation::findOrFail($id);
        $presentation->update($request->all()); 
        return $presentation;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\presentation  $presentation
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $presentation = Presentation::findOrFail($id);
        $presentation->delete();

        return 204;
       }
}
