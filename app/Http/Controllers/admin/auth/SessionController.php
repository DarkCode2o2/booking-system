<?php

namespace App\Http\Controllers\admin\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function adminCreate() {
        return view('admin.auth.admin-login');
    }
    
    public function adminStore(Request $request) {

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', Password::min(6)]
        ]);

        
        if (! Auth::guard('admin')->attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Sorry, those credentials do not match.',
            ]);
        }

        $request->session()->regenerate();

        return redirect('/admin/dashboard');
    }

    public function doctorCreate() {
        return view('admin.auth.doctor-login');
    }

    public function doctorStore(Request $request) {

        $attributes = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', Password::min(6)]
        ]);

        
        if (! Auth::guard('doctor')->attempt([
            'email' => $attributes['email'],
            'password' => $attributes['password'],
            'role' => 'doctor', // only allow doctor users
        ])) {
            throw ValidationException::withMessages([
                'email' => 'Sorry, those credentials do not match.',
            ]);
        }

        $request->session()->regenerate();

        return redirect('/doctor/dashboard');
    }
}
