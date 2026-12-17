<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MultiLoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'role' => 'required',
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if ($request->role === 'SuperAdmin') {
            if (Auth::guard('superadmin')->attempt($credentials, $remember)) {
                $request->session()->regenerate();
                return redirect()->route('superadmin.dashboard')->with('success', 'Welcome Super Admin!');
            }
        }

        if ($request->role === 'Admin') {
            if (Auth::guard('admin')->attempt($credentials, $remember)) {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard')->with('success', 'Welcome Admin!');
            }
        }

        if ($request->role === 'Teacher') {
            if (Auth::guard('teacher')->attempt($credentials, $remember)) {
                $request->session()->regenerate();
                return redirect()->route('teacher.dashboard')->with('success', 'Welcome Teacher!');
            }
        }

        return back()->withErrors(['email' => 'Invalid login credentials']);
    }

    public function logout(Request $request)
    {
        $guard = null;

        // Determine which guard is currently authenticated
        if (Auth::guard('superadmin')->check()) {
            $guard = 'superadmin';
        } elseif (Auth::guard('admin')->check()) {
            $guard = 'admin';
        } elseif (Auth::guard('teacher')->check()) {
            $guard = 'teacher';
        }

        if ($guard) {
            Auth::guard($guard)->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
