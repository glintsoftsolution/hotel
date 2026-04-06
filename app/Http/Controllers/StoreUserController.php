<?php

namespace App\Http\Controllers;

use App\storeUser;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StoreUserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return storeUser::All();
    }

    // public function getMappedStoreUser($userId) {
    //     $mappedStores = storeUser::where('user_id', $userId)->get();
    //     return response()->json($mappedStores);
    // }

    public function getMappedStoreUser($userId)
    {
        $mappedStores = StoreUser::join('users', 'store_users.user_id', '=', 'users.id')
            ->where('store_users.user_id', $userId)
            ->select('store_users.*', 'users.id as user_id') // Specify desired fields
            ->get();

        return response()->json($mappedStores);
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
        return storeUser::create($request->all());
    }
    
    /**
     * Display the specified resource.
     *
     * @param  \App\storeUser  $storeUser
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return storeUser::find($id);
    }

    // public function storeUserId($userId)
    // {
    //     $mappedStores = storeUser::where('user_id', $userId)
    //         ->pluck('store_id') // Get an array of store IDs
    //         ->toArray();

    //     return response()->json([
    //         'mappedStores' => $mappedStores,
    //     ], 200); // 200 OK
    // }

    public function updateStoreUser(Request $request, $id)
    {
        $StoreUser = StoreUser::findOrFail($id);
        $StoreUser->update($request->all()); 

        return $StoreUser;
    }

    public function update(Request $request, $id = null)
    {
        $data = $request->all();
        
        // Ensure 'store_id' is part of the request
        if (!isset($data['store_id'])) {
            return response()->json(['message' => 'store_id is required'], 400);
        }

        // Check if store-user association exists
        if ($id) {
            $record = StoreUser::find($id);
            if ($record) {
                $record->update($data);
                return response()->json(['message' => 'Record updated successfully', 'id' => $record->id]);
            }
        }

        // Create a new store-user association
        $newRecord = StoreUser::create($data);
        return response()->json(['message' => 'New record created successfully', 'id' => $newRecord->id]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\storeUser  $storeUser
     * @return \Illuminate\Http\Response
     */
    public function edit(storeUser $storeUser)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\storeUser  $storeUser
     * @return \Illuminate\Http\Response
     */

     public function getStoreUserId($userId) {
        $mappedStores = storeUser::where('user_id', $userId)->get();
        return response()->json($mappedStores);
    } 

     public function addStoreUsers(Request $request)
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
         $existingMapping = storeUser::where('user_id', $userId)
             ->where('store_id', $storeId)
             ->first();
     
         if ($existingMapping) {
             return response()->json(['message' => 'Store mapping already exists.'], 400);
         }
     
         // Create new mapping if it doesn't exist
         $mapping = new storeUser();
         $mapping->user_id = $userId;
         $mapping->store_id = $storeId;
         $mapping->createdBy = $createdBy; // Set the authenticated user's ID as the creator
         $mapping->save();
     
         return response()->json(['message' => 'Store mapping added successfully.']);
     }
     
 
     public function deleteStoreUser($userId, $storeId) {
         $mapping = storeUser::where('user_id', $userId)
                                     ->where('store_id', $storeId)
                                     ->first();
         if ($mapping) {
             $mapping->delete();
             return response()->json(['message' => 'Store mapping deleted successfully.']);
         }
     
         return response()->json(['message' => 'Store mapping not found.'], 404);
     }
 

    // Set a default store
    public function setDefaultStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'store_id' => 'required|exists:stores,id',
        ]);

        // Check if the user has access to the store
        $storeUser = StoreUser::where('user_id', $request->user_id)
            ->where('store_id', $request->store_id)
            ->first();

        if (!$storeUser) {
            return response()->json(['message' => 'User does not have access to this store'], 403);
        }

        // Reset existing default store
        StoreUser::where('user_id', $request->user_id)->update(['is_default' => false]);

        // Set new default store
        $storeUser->is_default = true;
        $storeUser->save();

        return response()->json(['message' => 'Default store set successfully'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\storeUser  $storeUser
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $storeUser = storeUser::findOrFail($id);
        $storeUser->delete();

        return 204;
       }

    }
