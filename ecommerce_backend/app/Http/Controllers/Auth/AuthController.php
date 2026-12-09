<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
    $user = User::create($request->validated());
    return response()->json(['user'=> new UserResource($user) , 'token'=>$user->createToken('auth')->plainTextToken] , 201);
    }


    public function login(LoginRequest $request)
    {
        $user = User::where('email' , $request->email)->first();
        if (!$user || !Hash::check($request->password , $user->password)) {
            return response()->json(['message'=> 'Invalid credentials'] , 401);
        }

        return response()->json(['user'=> new UserResource($user) , 
        'token'=> $user->createToken('auth')->plainTextToken]) ;
    }


    public function logout(Request $request)
     {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message'=> 'Logged out']) ;
     }

     public function me(Request $request)
     { 
        return new UserResource($request->user());

     }
}
