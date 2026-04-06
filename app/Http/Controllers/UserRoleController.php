<?php

namespace App\Http\Controllers;

use App\userRole;
use Illuminate\Http\Request;
use App\Http\Requests;

class UserRoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return UserRole::All();
    }

    public function roleSetup()
    {
        $role = UserRole::where('userRole', '!=', 'superAdmin')
        ->orderBy('userRole')
        ->get();

        return $role;
    }

        /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */    public function activeRole()
    {
        $activeRole = UserRole::where('status', '=', 'active')
        ->orderBy('userRole')
        ->get();

        return $activeRole;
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
        return UserRole::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\userRole  $userRole
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return UserRole::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\userRole  $userRole
     * @return \Illuminate\Http\Response
     */
    public function edit(userRole $userRole)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\userRole  $userRole
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $userRole = UserRole::findOrFail($id);
        $userRole->update($request->all()); 
        return $userRole;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\userRole  $userRole
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $userRole = UserRole::findOrFail($id);
        $userRole->delete();

        return 204;
       }

    // SOFT DELETE
    public function softDelete($id){

        $softDelete = UserRole::destroy($id);
        if ($softDelete) {
            $response = $this->successfulMessage(200, 'Archived Successfully', true,0, $softDelete);
        } else {

            $response = $this->notFoundMessage();
        }
        return response($response);
    }

    //    GET SOFT DELETED ITEMS
    public function softDeleted()
    {
        $softDeleted = UserRole::onlyTrashed()->get();

        $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
        return response($response);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = UserRole::onlyTrashed()->find($id);

        if (!is_null($restore)) {

            $restore->restore();
            $response = $this->successfulMessage(200, 'Successfully restored', true, $restore->count(), $restore);
        } else {

            return response($response);
        }
        return response($response);
    }

    //  PERMANENT DELETE
    public function permanentDeleteSoftDeleted($id)
    {
        $deleteSoftDeletedPermanent = UserRole::onlyTrashed()->find($id);

        if (!is_null($deleteSoftDeletedPermanent)) {

            $deleteSoftDeletedPermanent->forceDelete();
            $response = $this->successfulMessage(200, 'Successfully deleted', true, 0, $deleteSoftDeletedPermanent);
        } else {

            return response($response);
        }
        return response($response);
    }

    //returns both non-deleted and softDeleted
    public function notesWithSoftDelete()
    {

        $notesWithSoftDelete = UserRole::withTrashed()->get();
        $response = $this->successfulMessage(200, 'Successfully', true, $notesWithSoftDelete->count(), $notesWithSoftDelete);
        return response($response);

    }


    // MESSAGE
    private function notFoundMessage()
    {

        return [
            'code' => 404,
            'message' => 'Note not found',
            'success' => false,
        ];

    }

    private function successfulMessage($code, $message, $status, $count, $payload)
    {

        return [
            'code' => $code,
            'message' => $message,
            'success' => $status,
            'count' => $count,
            'data' => $payload,
        ];
    }

}
