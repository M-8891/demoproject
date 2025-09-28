<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // dd($request);
        if ($request->input()) {

            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (Auth::guard('web')->attempt([
                'email' => $request->email,
                'password' => $request->password,
            ])) {
                return redirect()->route('admin-dashboard');
            }
            return redirect()->route('auth-login')->with('error', 'Invalid Email & Password');
        }
        return view('auth/login');
    }

    public function form(Request $request)
    {
        if ($request->input()) {
            // dd($request);
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'mobile' => 'required',
                'password' => 'required',
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'password' => Hash::make($request->password),
            ]);

            return redirect()->route('auth-login');
        }
        return view('auth/form');
    }

    public function logout(Request $request)  {
 Auth::logout();
         return view('auth-login');
}


}
