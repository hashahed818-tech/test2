<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Nette\Schema\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|unique:users,phone',
        'password' => 'required|string|min:6',
        'role' => 'sometimes|in:borrower,librarian',
        
        'secret_key' => 'nullable|string', 
    ]);

    
    $userRole = 'borrower'; 

    if (isset($validated['role']) && $validated['role'] === 'librarian') {
        if (isset($validated['secret_key']) && $validated['secret_key'] === 'LIBRARIAN2026') {
            $userRole = 'librarian';
        } else {
            
            return response()->json([
                'status' => 'error',
                'message' => 'Library owner account creation not authorized; incorrect password.'
            ], 403);
        }
    }

    $user = User::create([
        'name' => $validated['name'],
        'phone' => $validated['phone'],
        'password' => Hash::make($validated['password']),
        'role' => $userRole,
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'status' => 'success',
        'message' => 'Account created successfully',
        'user' => $user,
        'token' => $token,
    ], 201);
}


    public function login(Request $request){
        $request->validate([
        'phone'=>'required|string',
        'password'=>'required|string'
        ]);
        $user=User::where('phone',$request->phone)->first();
        if(!$user||!Hash::check($request->password,$user->password)){
            return response()->json([
            'message'=>'phone or password is incorrect'
           ],401 );
        }
        $token=$user->createToken('auth_token')->plainTextToken;
    
    return response()->json([
        'user'=>$user,
        'token'=>$token
    ],200);
    }
    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message'=>'logout successfully'
        ],200);
    }
}
