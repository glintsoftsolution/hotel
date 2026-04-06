<?php

namespace App\Http\Controllers;

use App\compartment;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CompartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return compartment::All();
    }

    public function freeCompartments()
    {
        // Check today's date for debugging
        $today = Carbon::today();
        // \Log::info('Today\'s date:', ['date' => $today->toDateString()]);
    
        // Fetch compartments
        $compartments = Compartment::where('condition', 'free')
            ->where(function ($query) use ($today) {
                $query->whereDate('release_date', '<=', $today) // Include today's date
                      ->orWhereNull('release_date'); // Include rows with null release_date
            })
            ->orderBy('id')
            ->get();
    
        // Log the compartments fetched
        // \Log::info('Free compartments:', ['data' => $compartments]);
    
        return $compartments;
    }
    

    public function freeAndPendingCompartments()
    {
        $compartment = compartment::select()
        ->where('condition', 'free')
        ->orderBy('id')
        ->get();

        return $compartment;
    }

    public function getLastCompartmentNumber()
    {
        $lastCompartment = Compartment::orderBy('id', 'desc')->first();
        return response()->json(['last_com_number' => $lastCompartment ? $lastCompartment->com_number : null]);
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
        $request->validate([
            'compartments' => 'required|array',
            // 'compartments.*.com_number' => 'required|string',
            'compartments.*.condition' => 'required|string',
            'compartments.*.status' => 'required|string',
            'compartments.*.release_date' => 'nullable|date',
        ]);
    
        DB::beginTransaction();
    
        try {
            $userName = Auth::user()->FullName;
    
            foreach ($request->input('compartments') as $data) {
                $compartment = new Compartment([
                    'com_number' => $data['com_number'],
                    'category' => $data['category'],
                    'condition' => $data['condition'],
                    'status' => $data['status'],
                    'release_date' => $data['release_date'],
                    'createdBy' => $userName,
                ]);
    
                $compartment->save();
            }
    
            DB::commit();
    
            return response()->json(['message' => 'Compartments created successfully'], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    

    /**
     * Display the specified resource.
     *
     * @param  \App\compartment  $compartment
     * @return \Illuminate\Http\Response
     */
    public function show(compartment $compartment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\compartment  $compartment
     * @return \Illuminate\Http\Response
     */
    public function edit(compartment $compartment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\compartment  $compartment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, compartment $compartment)
    {
        //
    }

    public function updateCompartment(Request $request)
    {
        $validated = $request->validate([
            'admit_corpse_id' => 'required|integer|exists:admit_corpses,id',
            'new_compartment_id' => 'required|integer|exists:compartments,id',
        ]);

        try {
            DB::beginTransaction();

            $admitCorpseId = $validated['admit_corpse_id'];
            $newCompartmentId = $validated['new_compartment_id'];

            // Get the new compartment
            $newCompartment = Compartment::findOrFail($newCompartmentId);

            if ($newCompartment->condition !== 'free') {
                return response()->json(['message' => 'Selected compartment is not free.'], 400);
            }

            // Get the current compartment associated with the admit_corpse
            $currentCompartment = Compartment::where('admit_corpses_id', $admitCorpseId)->first();

            // Free the current compartment if exists
            if ($currentCompartment) {
                $currentCompartment->update([
                    'admit_corpses_id' => null,
                    'condition' => 'free',
                    'release_date' => null,
                ]);
            }

            // Update the new compartment
            $newCompartment->update([
                'admit_corpses_id' => $admitCorpseId,
                'condition' => 'occupied',
            ]);

            // Update the admit_corpse occupant_type to match the compartment category
            $admitCorpse = AdmitCorpse::findOrFail($admitCorpseId);
            $admitCorpse->update([
                'occupant_type' => $newCompartment->category,
            ]);

            DB::commit();

            return response()->json(['message' => 'Compartment updated successfully.'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error updating compartment.', 'error' => $e->getMessage()], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\compartment  $compartment
     * @return \Illuminate\Http\Response
     */
    public function destroy(compartment $compartment)
    {
        //
    }
}
