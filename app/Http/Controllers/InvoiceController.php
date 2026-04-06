<?php

namespace App\Http\Controllers;

use App\invoice;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }
    
    public function getUndertakingList() 
    {
        $undertaking = invoice::query()
            ->join('admit_corpses', 'invoices.admit_corpses_id', '=', 'admit_corpses.id')
            ->select(
                'invoices.*',
                'admit_corpses.name',
                'admit_corpses.number',
                'admit_corpses.occupant_type',
                'admit_corpses.gender',
                'admit_corpses.depositDate',
                'admit_corpses.dischargeDate',
                \DB::raw('DATEDIFF(admit_corpses.dischargeDate, admit_corpses.depositDate) AS days')
            )
            ->where('invoices.status', 'pending')
            ->get();
    
        return $undertaking;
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function show(invoice $invoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function edit(invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, invoice $invoice)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function destroy(invoice $invoice)
    {
        //
    }
}
