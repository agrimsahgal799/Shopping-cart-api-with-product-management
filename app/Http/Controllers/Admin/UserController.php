<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(){
        // Fetch users from the database
        $users = User::orderBy('id','DESC')->paginate(5); // Assuming you have a User model

        // Return the view with users data
        return view('admin.users.index', compact('users'));     
    }

    public function show($id){
       $user = User::where('id', $id)->get()->first();
       return response()->json(['error'=>false,'user'=>$user]); 
    }

    public function edit($id){
        // Fetch user by ID
        $user = User::findOrFail($id);

        // Return the view with user data
        return view('admin.users.edit', compact('user'));
    }
}
