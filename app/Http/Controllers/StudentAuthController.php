<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentActivateRequest;
use App\Http\Requests\StudentLoginRequest;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class StudentAuthController extends Controller
{
    public function showActivateForm() {
        return view('student.activate');
    }

    public function showLoginForm() {
        return view('student.login');
    }

    public function activate(StudentActivateRequest $request) {
        $s = Student::where('email', $request->email)->first();
        if ($s->activation_code !== $request->activation_code)
            return back()->withErrors(['activation_code' => 'كود غير صحيح']);
        
        if (now()->isAfter($s->activation_code_expires_at))
            return back()->withErrors(['activation_code' => 'الكود منتهي الصلاحية']);
        
        if ($s->is_active)
            return back()->withErrors(['email' => 'الحساب مفعل بالفعل']);
        
        $s->update([
            'password' => Hash::make($request->password),
            'is_active' => true,
            'activation_code' => null
        ]);
        
        return redirect()->route('student.login')->with('success', 'تم التفعيل بنجاح');
    }

    public function login(StudentLoginRequest $request) {
        if (!Auth::guard('student')->attempt($request->only('email','password')))
            return back()->withErrors(['email' => 'بيانات غير صحيحة'])->withInput();
        
        if (!Auth::guard('student')->user()->is_active) {
            Auth::guard('student')->logout();
            return back()->withErrors(['email' => 'الحساب غير مفعل']);
        }
        
        $request->session()->regenerate();
        return redirect()->route('student.dashboard');
    }

    public function logout(Request $request) {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('student.login');
    }
}
