<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showlogin()
    {
        return view('login');
    }
    public function login(Request $request)
    {
        $user = User::where('email' , $request->email)->first();
        if($user && Hash::check($request->password,$user->password)){
            session(['login' => true]);
            return redirect('/index');
        }
        return back()->with('error' , 'invalid email and password');
    }
    public function logout()
    {
        session()->forget('login');
        return redirect('/');
    }

}
