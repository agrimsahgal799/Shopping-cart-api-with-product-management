<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(){
        return view('admin.auth.login');
    }

    public function loginValidate(Request $request){
        // Validate the request data
        $credentials = $request->only('email', 'password');

        if (auth()->guard('admin')->attempt($credentials)) {
            // Authentication passed, redirect to the dashboard
            return redirect()->route('admin.dashboard');
        }

        // Authentication failed, redirect back with an error
        return redirect()->back()->withErrors(['error' => 'Invalid login credentials'])->withInput();
    }
    public function logout(){
        auth()->guard('admin')->logout();
        return redirect()->route('admin.login');
    }

}
