<?php

namespace App\Http\Controllers;

use App\multiStoreMapping;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class MultiStoreMappingController extends Controller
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

    public function multiStoreMappingId($userId) {
        $mappedStores = MultiStoreMapping::where('user_id', $userId)->get();
        return response()->json($mappedStores);
    }   


    public function addMappedStore(Request $request)
    {
        $userId = $request->user_id;
        $storeId = $request->store_id;
    
        // Retrieve the authenticated user
        $authUser = auth()->user();
    
        if (!$authUser) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
    
        $createdBy = $authUser->FullName; // Use the authenticated user's ID as createdBy
    
        // Check if the mapping already exists
        $existingMapping = MultiStoreMapping::where('user_id', $userId)
            ->where('store_id', $storeId)
            ->first();
    
        if ($existingMapping) {
            return response()->json(['message' => 'Store mapping already exists.'], 400);
        }
    
        // Create new mapping if it doesn't exist
        $mapping = new MultiStoreMapping();
        $mapping->user_id = $userId;
        $mapping->store_id = $storeId;
        $mapping->createdBy = $createdBy; // Set the authenticated user's ID as the creator
        $mapping->save();
    
        return response()->json(['message' => 'Store mapping added successfully.']);
    }
    

    public function deleteMappedStore($userId, $storeId) {
        $mapping = MultiStoreMapping::where('user_id', $userId)
                                    ->where('store_id', $storeId)
                                    ->first();
        if ($mapping) {
            $mapping->delete();
            return response()->json(['message' => 'Store mapping deleted successfully.']);
        }
    
        return response()->json(['message' => 'Store mapping not found.'], 404);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

        public function store(Request $request)
        {
            return MultiStoreMapping::create($request->all());
        }

        public function saveMultiStore(Request $request) {
            $data = $request->validate([
                'user_id' => 'required|integer',
                'role' => 'required|string',
                'createdBy' => 'required|string',
                'store_ids' => 'required|array',
                'store_ids.*' => 'integer',
            ]);
        
            $userId = $data['user_id'];
            $role = $data['role'];
            $createdBy = $data['createdBy'];
            $storeIds = $data['store_ids'];
        
            foreach ($storeIds as $storeId) {
                // Check if the mapping already exists
                $existingMapping = MultiStoreMapping::where('user_id', $userId)
                    ->where('store_id', $storeId)
                    ->first();
        
                if (!$existingMapping) {
                    // Create new mapping if it doesn't exist
                    MultiStoreMapping::create([
                        'user_id' => $userId,
                        'store_id' => $storeId,
                        'role' => $role,
                        'createdBy' => $createdBy,
                    ]);
                }
            }
        
            return response()->json(['message' => 'Stores updated successfully.'], 200);
        }
        

        public function update(Request $request, $id)
        {
            $data = $request->all();
        
            $record = MultiStoreMapping::find($id);
        
            if ($record) {
                $record->update($data);
            } else {
                MultiStoreMapping::create($data);
            }
        
            return response()->json(['message' => 'Record saved or updated successfully']);
        }
    /**
     * Display the specified resource.
     *
     * @param  \App\multiStoreMapping  $multiStoreMapping
     * @return \Illuminate\Http\Response
     */
    public function show(multiStoreMapping $multiStoreMapping)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\multiStoreMapping  $multiStoreMapping
     * @return \Illuminate\Http\Response
     */
    public function edit(multiStoreMapping $multiStoreMapping)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\multiStoreMapping  $multiStoreMapping
     * @return \Illuminate\Http\Response
     */
    public function addMappings(Request $request)
    {
        $userName = Auth::user()->FullName;
    
        // Validate the incoming request
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'store_ids' => 'required|array', // Validate as an array
            'store_ids.*' => 'exists:stores,id', // Ensure each ID exists in the `stores` table
            'createdBy' => 'required|string',
        ]);
    
        $createdMappings = [];
        foreach ($validated['store_ids'] as $storeId) {
            $mapping = MultiStoreMapping::updateOrCreate(
                [
                    'user_id' => $validated['user_id'],
                    'store_id' => $storeId,
                ],
                [
                    'createdBy' => $userName,
                ]
            );
            $createdMappings[] = $mapping;
        }
    
        return response()->json([
            'message' => 'Mappings created/updated successfully.',
            'data' => $createdMappings,
        ], 200); // 200 OK
    }
    
    public function removeMappings(Request $request)
    {
        $userName = Auth::user()->FullName;
        
        // Validate the incoming request
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'store_ids' => 'required|array',
            'store_ids.*' => 'exists:stores,id',
        ]);
    
        // Perform batch deletion
        $deletedCount = MultiStoreMapping::where('user_id', $validated['user_id'])
            ->whereIn('store_id', $validated['store_ids'])
            ->delete();
    
        return response()->json([
            'message' => 'Mappings removed successfully.',
            'deleted_count' => $deletedCount,
        ], 200);
    }
    
    

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\multiStoreMapping  $multiStoreMapping
     * @return \Illuminate\Http\Response
     */
    public function destroy(multiStoreMapping $multiStoreMapping)
    {
        //
    }
}
