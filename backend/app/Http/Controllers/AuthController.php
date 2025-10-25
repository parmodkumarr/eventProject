<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function signup (Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string",
            "email" => 'required|email',
            "password" => "required|string"
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        $token = $user->createToken('AccessToken')->plainTextToken;

        return response()->json(["user" => $user, "toekn" => $token], 200);
    }

    public function login (Request $request)
    {
        $validated = $request->validate([
            "email" => 'required|email',
            "password" => "required|string"
        ]);

        if(Auth::attempt($validated))
        {
            $user = User::where('email',$validated['email'])->first();

            $token = $user->createToken('AccessToken')->plainTextToken;

            return response()->json(["user" => $user, "toekn" => $token], 200);
        }

        return response()->json("User Not Found", 404);

    }

}
