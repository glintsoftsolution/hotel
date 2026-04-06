<?php

namespace App\Http\Controllers;

use App\supplier;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SupplierController extends Controller
    {
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // return supplier::All();

        $supplier = supplier::select()
        ->orderBy('description')
        ->get();

        return $supplier;
    }

    public function activeSuppliers()
    {
        $activeSuppliers = supplier::where('status', '=', 'active')
        ->get();

        return $activeSuppliers;
    }

    // public function supplierOrders(){
    //     $supplierOrders = supplier::with('purchaseOrder')
    //     ->where('status', '=', 'active')
    //     ->get();

    //     return $supplierOrders;
    // }

    public function supplierOrders()
    {
        $supplierOrders = Supplier::with(['purchaseOrder' => function ($query) {
            $query->where('selected', null)
            ->where('purchase_orders.status', '=', 'Received');
            }])
            ->where('status', '=', 'active')
            ->get();

        return $supplierOrders;
    }

    public function paidSupplierOrders()
    {
        $supplierOrders = Supplier::with(['purchaseOrder' => function ($query) {
            $query->where('selected', 1);
            }])
            ->where('status', '=', 'active')
            ->get();

        return $supplierOrders;
    }

    //  public function paidSupplierOrders()
    // {
    //     $supplierOrders = Supplier::leftJoin('purchase_orders', 'suppliers.id', '=', 'purchase_orders.supplier')
    //         ->where('suppliers.status', '=', 'active')
    //         ->where('purchase_orders.selected', '=', 1)
    //         ->select('suppliers.*') // Select the columns from the suppliers table
    //         ->get();

    //     return $supplierOrders;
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
        return supplier::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return supplier::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function edit(supplier $supplier)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $supplier = supplier::findOrFail($id);
        $supplier->update($request->all()); 
        return $supplier;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $supplier = supplier::findOrFail($id);
        $supplier->delete();

        return 204;
       }
    }