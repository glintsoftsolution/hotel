<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\userRole;
use Carbon\Carbon;
use App\loginLog;
use App\User;
use App\accesslevel;
use App\permission;


class AuthController extends Controller {
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return User::All();
    }

    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth:api', ['except' => ['login', 'register']]);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    // public function login(Request $request){
    // 	$validator = Validator::make($request->all(), [
    //         // 'email' => 'required|email',
    //         'UserName' => 'required',
    //         'password' => 'required|string|min:6',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json($validator->errors(), 422);
    //     }

    //     if (! $token = auth()->attempt($validator->validated())) {
    //         return response()->json(['error' => 'Either user name or password is wrong.'], 401);
    //     }

    //     return $this->createNewToken($token);
    // }

        public function login(Request $request) {
            $validator = Validator::make($request->all(), [
                'UserName' => 'required',
                'password' => 'required|string|min:6',
            ]);

            if ($validator->fails()) {
                LoginLog::create([
                    'user_id' => null,
                    'time' => Carbon::now(),
                    'status' => 'failure'
                ]);

                return response()->json($validator->errors(), 422);
            }

            // Check if user exists first
            $user = User::where('UserName', $request->UserName)->first();

            if (!$user) {
                LoginLog::create([
                    'user_id' => null,
                    'time' => Carbon::now(),
                    'status' => 'failure'
                ]);

                return response()->json(['error' => 'Username not found'], 401);
            }

            // Attempt authentication
            if (!$token = auth()->attempt($validator->validated())) {
                LoginLog::create([
                    'user_id' => $user->id,
                    'time' => Carbon::now(),
                    'status' => 'failure'
                ]);

                return response()->json(['error' => 'Invalid password'], 401);
            }

            // Log successful login
            LoginLog::create([
                'user_id' => $user->id,
                'time' => Carbon::now(),
                'status' => 'success'
            ]);

            return $this->createNewToken($token);
        }

    /**
     * Register a User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    

    public function register1(Request $request)
    {
        // Begin transaction
        DB::beginTransaction();

        try {
            // Validate the incoming request
            $validator = Validator::make($request->all(), [
                'employeeID' => 'required|string|max:20|unique:users',
                'UserName' => 'required|string|max:255|unique:users',
                'email' => 'nullable|email', // Added nullable email validation
                'FullName' => 'required|string|max:255',
                'gender' => 'required|string',
                'password' => 'required|string|min:5',
                'userRole' => 'required|string|max:50',
                'status' => 'required|string|max:255',
                'createdBy' => 'required|string', // Assuming 'createdBy' is a required string field
            ]);

            // If validation fails, return the error messages
            if ($validator->fails()) {
                return response()->json($validator->errors(), 400);
            }

            // Create the user with the validated data
            $user = User::create(array_merge(
                $validator->validated(),
                ['password' => bcrypt($request->password)] // Encrypt the password
            ));

            // Assign Access Levels (if provided)
            if ($request->has('accessLevel')) {
                foreach ($request['accessLevel'] as $role) {
                    UserRole::firstOrCreate([
                        'user_id' => $user['id'],         // Link user_id to the user
                        'accessLevel_id' => $role         // Link access level to the user
                    ]);
                }
            }

            // Assign Permissions (if provided)
            if ($request->has('permission')) {
                Permission::firstOrCreate([
                    'user_id' => $user['id'],         // Link user_id to the user
                    'createdBy' => $request->input('createdBy'), // Who created the permission
                    // Assuming permissions are 'read', 'write', 'modify', 'delete' and boolean
                    'read' => $request['permission']['read'] ?? false,
                    'write' => $request['permission']['write'] ?? false,
                    'modify' => $request['permission']['modify'] ?? false,
                    'delete' => $request['permission']['delete'] ?? false,
                ]);
            }

            // Commit the transaction
            DB::commit();

            // Return success response
            return response()->json([
                'message' => 'User successfully registered',
                'user' => $user
            ], 201);

        } catch (\Exception $e) {
            // Rollback the transaction in case of an error
            DB::rollBack();

            // Return error response
            return response()->json([
                'message' => 'An error occurred during registration.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user.employeeID' => 'required|string|max:20|unique:users,employeeID',
            'user.UserName' => 'required|string|max:255|unique:users,UserName',
            'user.FullName' => 'required|string|max:255',
            'user.gender' => 'required|string',
            'user.password' => 'required|string|min:5',
            'user.userRole' => 'required|string|max:50',
            'user.status' => 'required|string|max:255',
            'accessLevel' => 'required|array',
            'permission' => 'required|array',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }
    
        DB::beginTransaction();
    
        try {
            // Extract validated data
            $data = $validator->validated();
            $userData = $data['user'];
    
            // Use the authenticated user's FullName as createdBy if not provided
            $userData['createdBy'] = $userData['createdBy'] ?? auth()->user()->FullName;
    
            // Create the user
            $user = User::create(array_merge(
                $userData,
                ['password' => bcrypt($userData['password'])]
            ));
    
            // Assign Access Levels
            if (isset($data['accessLevel'])) {
                foreach ($data['accessLevel'] as $key => $value) {
                    UserRole::firstOrCreate([
                        'user_id' => $user->id,
                        'accessLevel_id' => $key,
                        'value' => $value
                    ]);
                }
            }
    
            // Assign Permissions
            if (isset($data['permission'])) {
                UserPermission::create([
                    'user_id' => $user->id,
                    ...$data['permission']
                ]);
            }
    
            DB::commit();
    
            return response()->json([
                'message' => 'User registered successfully',
                'user' => $user,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Registration failed', 'error' => $e->getMessage()], 500);
        }
    }
    


    // password Reset
    public function profileedit(Request $request, $id)
    {
        $user = User::findOrFail($id);

    //         // Check if a new password is provided in the request
    // if ($request->has('password')) {
    //     $user->password = bcrypt($request->input('password'));
    //     // or $user->password = Hash::make($request->input('password')); // If using Hash facade
    // }

        $user->employeeID = request('employeeID');
        $user->UserName = request('UserName');
        $user->email = request('email');
        $user->FullName = request('FullName');
        $user->gender = request('gender');
        $user->password = request('password');
        // $user->password = bcrypt(request('password'));
        $user->userRole = request('userRole');
        $user->status = request('status');

        $user->save();
        
        return $user;
    }

    public function update($id, Request $request){
        //validator place
        $users = user::find($id);
        $users->employeeID = $request->employeeID;
        $users->UserName = $request->UserName;
        $users->email = $request->email;
        $users->FullName = $request->FullName;
        $users->gender = $request->gender;
        $users->password = bcrypt($request->password);
        $users->userRole = $request->userRole;
        $users->status = $request->status;
        $users->phone = $request->phone;
        // $users->thumbnail = $request->avatar->store('avatars','public');
        $users->save();
      
        return $users;
      
      }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout() {
        auth()->logout();

        return response()->json(['message' => 'User successfully signed out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh(Request $request) {
        try {
            $newToken = auth()->refresh();
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return response()->json(['error' => 'Token is invalid'], 401);
        }
    
        return response()->json([
            'access_token' => $newToken,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60,
            'user' => auth()->user()  // Ensure the frontend gets updated user data
        ]);
    }  

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function userProfile() {
        
        // return response()->json(auth()->user());
        // return response()->json(Auth::user());

        $user = Auth::user();
        // $user->makeVisible(['password']);

        // $user->load('AccessLevel')->load('Permission')->load('storeUser');
        $user->load('AccessLevel', 'Permission', 'storeUser.store');

        return $user;
    }

    public function userAccessPermissions($id) {
        
        // return response()->json(auth()->user());
        // return response()->json(Auth::user());

        $user = user();
        $user->load('AccessLevel')->load('Permission');

        return $user;
    }

    public function userSales()
    {
        $user = Auth::user();
        $user->load('order');

        return $user;
    } 

    public function authUserNote()
    {
        $user = Auth::user();
        $userWithNote = User::with('note')->find($user->id);
        return $userWithNote;
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function createNewToken($token){
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60,
            'user' => auth()->user()
        ]);
    }

}
