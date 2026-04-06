<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\User;
use App\accesslevel;
use App\permission;
use App\MultiStoreMapping;
use App\StoreUser;
use App\store;


class UserController extends Controller
{
    public function index()
    {
        // return User::All();

        $users = User::with('accessLevel', 'permission', 'storeUser.store')->get();

        return $users;
    } 


    public function editUserAccessPermission(Request $request, $id)
    {
        $user = User::findOrFail($id);
        // $user->makeVisible(['password']);
        $user->load('AccessLevel')->load('Permission')->load('order');

        return $user;
    } 

    public function storeUsers() 
    {
        $storeUsers = DB::table('users')
        ->leftJoin('store_users', 'users.id', '=', 'store_users.user_id')
        ->leftJoin('stores', 'store_users.store_id', '=', 'stores.id')
        ->select('users.*', 'stores.storeName', 'store_users.createdBy')
        ->get();

        return $storeUsers;
    }

    

    // public function show($id)
    // {
    //     $user = User::findOrFail($id);
    //     $user->makeVisible(['password']);
    //     return $user;
    // }

    // public function userAccesslevels()
    // {
    //     $users = User::join('accesslevels', 'users.access_id', '=', 'accesslevels.user_id')
    //     // ->where('orders.created_at', Carbon::today())       
    //     ->get(['users.*', 'accesslevels.*']);

    //     return $users;
    //     // return User::All();
    // }

    
    // GET UNIQUE NUMBER
    public function userLastId()
    {
        $record = User::select('id')
        ->orderBy('id','desc')
        ->withTrashed()
        ->first();

        $id = $record ? $record->id : '0';   

        return $id + 1;
    }


       
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function userAccessLevel()
    {
        $users = User::join('accesslevels', 'users.id', '=', 'accesslevels.userID')
        // ->where('orders.created_at', Carbon::today())       
        ->get(['users.*', 'accesslevels.*']);

        return $users;
    }
       
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function cashierSales($id)
    {
        $users = User::join('orders', 'users.id', '=', 'orders.user_id')
        ->get(['users.*', 'orders.cartTotal']);

        return $users = User::findOrFail($id);
    }

    public function cashierDetailSales(Request $request, $id)
    {
        $cashierDetailSales = User::with(
        'order.orderDetail',
        )
        ->findOrFail($id);

        return $cashierDetailSales;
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
    // public function store(Request $request)
    // {
    //     return User::create($request->all());
    // }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // Save User
            $user = User::create([
                'employeeID' => $request->userForm['employeeID'],
                'UserName' => $request->userForm['UserName'],
                'email' => $request->userForm['email'],
                'FullName' => $request->userForm['FullName'],
                'password' => bcrypt($request->userForm['password']),
                'gender' => $request->userForm['gender'],
                'userRole' => $request->userForm['userRole'],
                'status' => $request->userForm['status'],
                'phone' => $request->userForm['phone'],
                'createdBy' => $request->userForm['createdBy'],
                'image' => $request->userForm['image'],
            ]);

            // Save Access Levels
            $accessLevelData = $request->accessLevelForm;
            $accessLevelData['user_id'] = $user->id; // Assign user_id
            AccessLevel::create($accessLevelData);

            // Save Permissions
            $permissionData = $request->permissionForm;
            $permissionData['user_id'] = $user->id; // Assign user_id
            Permission::create($permissionData);

            DB::commit();

            return response()->json(['message' => 'User, Access Levels, and Permissions saved successfully.'], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['message' => 'Failed to save user.', 'error' => $e->getMessage()], 500);
        }
    } 
    
    /**
     * Display the specified resource.
     *
     * @param  \App\supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Retrieve the user with the associated store_user_id
        $user = User::select('users.*', 'store_users.id as store_user_id')
            ->join('store_users', 'users.id', '=', 'store_users.user_id')
            ->where('users.id', $id)
            ->firstOrFail();
    
        // Format the response to include store_user_id inside the user object
        return $user;
    }
    

    public function getDistinctStores($userId)
    {
        $user = User::findOrFail($userId);

        $stores = Store::query()
            ->join('store_users', 'stores.id', '=', 'store_users.store_id')
            ->join('multi_store_mappings', 'stores.id', '=', 'multi_store_mappings.store_id')
            ->where('store_users.user_id', $user->id)
            ->orWhere('multi_store_mappings.user_id', $user->id)
            ->distinct()
            ->select('stores.*') // Select only distinct stores
            ->get();
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function edit(user $user)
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
        $user = User::findOrFail($id);

        if ($request->has('password')) {
            $user->password = bcrypt($request->input('password'));
            // or $user->password = Hash::make($request->input('password')); // If using Hash facade
        }

        $user->employeeID = request('employeeID');
        $user->UserName = request('UserName');
        $user->email = request('email');
        $user->FullName = request('FullName');
        $user->gender = request('gender');
        $user->password = bcrypt(request('password'));
        $user->userRole = request('userRole');
        $user->status = request('phone');
        $user->status = request('status');

        // $user->save();
        
        return $user;
    }

    public function statusUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($request->all()); 
        return $user;
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id){
        $user = User::findOrFail($id);
        $user->delete();

        return 204;
    }

    // SOFT DELETE
     public function softDelete($id){

        $softDelete = User::destroy($id);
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
        $softDeleted = User::onlyTrashed()->get();

        $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
        return response($response);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = User::onlyTrashed()->find($id);

        if (!is_null($restore)) {

            $restore->restore();
            $response = $this->successfulMessage(200, 'Successfully restored', true, $restore->count(), $restore);
        } else {

            return response($response);
        }
        return response($response);
    }

    public function permanentDeleteSoftDeleted($id)
    {
        $deleteSoftDeletedPermanent = User::onlyTrashed()->find($id);

        if (!is_null($deleteSoftDeletedPermanent)) {

            $deleteSoftDeletedPermanent->forceDelete();
            $response = $this->successfulMessage(200, 'Successfully deleted', true, 0, $deleteSoftDeletedPermanent);
        } else {

            return response($response);
        }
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

