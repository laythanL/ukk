<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{

    // FORM LOGIN
    public function loginForm()
    {
        return view('auth.login');
    }


    // FORM REGISTER
    public function registerForm()
    {
        return view('auth.register');
    }


    // PROSES REGISTER
    public function register(Request $request)
    {

        // VALIDASI
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'alamat' => 'required'
        ]);


        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'alamat' => $request->alamat,
            'role' => 'user',
        ]);
        return redirect('/login')->with('success','Register berhasil');
    }



    // PROSES LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required',
            'password'=>'required',
        ]);
        if(Auth::attempt($request->only('email','password'))){
            if(Auth::user()->role == 'admin'){
                return redirect('/admin');
            }else{
                return redirect()->intended('/user');
            }
        }
        return back()->with('error','Email atau Password salah');

    }



    // LOGOUT
    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }


}
