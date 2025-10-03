<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Authcontroller extends Controller
{
    public function login()
    {

        return view('auth.login');
    }

    public function handlelogin(AuthRequest $request)
    {
        $credentials = $request->only(['email', 'password']);
        if(Auth::attempt($credentials)){
             return redirect()->route('dashboard');
        }else{
            return redirect()->back()->with('error_msg', 'paramètre de connexion non reconnu');
        }
    }

}

