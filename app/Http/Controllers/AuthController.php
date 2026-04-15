<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLoginForm() {
        return view('auth.login');
    }

    public function showRegisterForm() {
        return view('auth.register');
    }

    public function login(LoginRequest $request) {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->withErrors(['email' => 'بيانات غير صحيحة'])->withInput();
        }

        $user = Auth::user();
        // status check applies ONLY to doctor — admin passes freely
        if ($user->role->name === 'doctor' && $user->status !== 'approved') {
            Auth::logout();
            return back()->withErrors(['email' => 'حسابك قيد المراجعة'])->withInput();
        }
        
        $request->session()->regenerate();
        
        return match($user->role->name) {
            'admin'  => redirect()->route('admin.dashboard'),
            'doctor' => redirect()->route('doctor.dashboard'),
            default  => redirect('/'),
        };
    }

    public function register(RegisterRequest $request) {
        $role = Role::where('name', 'doctor')->firstOrFail();
        
        User::create(array_merge($request->only('name','email','national_id'), [
            'password' => Hash::make($request->password),
            'role_id'  => $role->id,
            'status'   => 'pending',
        ]));
        
        return redirect()->route('login')->with('success', 'تم التسجيل، انتظر الموافقة');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
