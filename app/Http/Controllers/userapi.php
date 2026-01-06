<?php
/*
دكنوره هاد برجع جيسون
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class userapi extends Controller
{
    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        if (!Auth::attempt(['email' => $email, 'password' => $password])) {
            return response()->json(['message' => 'Login failed'], 401);
        }

        return response()->json(['message' => 'Login success'], 200);
    }

    public function register(Request $request)
    {
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);

        Auth::login($user);

        return response()->json(['message' => 'Register success'], 201);
    }

    public function logout()
    {
        Auth::logout();
        return response()->json(['message' => 'Logout success'], 200);
    }
}
*/