<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->idrole == 1) {
                return redirect()->intended('admin/dashboard');
            } elseif ($user->idrole == 2) {
                return redirect()->intended('superadmin/dashboard');
            }
        }

        return back()->withErrors(['username' => 'Username atau password salah']);
    }

        protected function username()
    {
        return 'username';
    }


    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/login');
    }
}
