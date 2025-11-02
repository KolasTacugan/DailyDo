<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // Show registration form
    public function show()
    {
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->first_name . ' ' . $request->last_name, // fill name
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);



        // Automatically log in the user
        Auth::login($user);

        // New - redirect to login page
        return redirect()->route('login.form')->with('success', 'Registration successful! You can now log in.');

    }
}
