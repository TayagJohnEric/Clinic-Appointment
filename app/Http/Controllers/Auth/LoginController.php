<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    //

        public function showLoginForm()
    {
        return view('auth.login');
    }

   // Handle login
    public function login(Request $request)
    {
        // 1. Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Attempt login
       if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'doctor', 
        ])) {

       

            $request->session()->regenerate();

            return redirect()->intended('/doctor/dashboard');
        }

        // 5. If login fails
        return back()->withErrors([
            'email' => 'Invalid credentials',
           
        ])->onlyInput('email');
    }


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

}
