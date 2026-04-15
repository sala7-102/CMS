<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

class AdminDoctorController extends Controller
{
    public function pending() {
        $doctors = User::whereHas('role', fn($q) => $q->where('name','doctor'))
                       ->where('status','pending')->get();
        return view('admin.doctors', compact('doctors'));
    }
    
    public function approve($id) {
        $user = User::findOrFail($id);
        abort_if($user->role->name !== 'doctor', 403);
        $user->update(['status' => 'approved']);
        return back()->with('success', 'تمت الموافقة');
    }
    
    public function reject($id) {
        $user = User::findOrFail($id);
        abort_if($user->role->name !== 'doctor', 403);
        $user->update(['status' => 'rejected']);
        return back()->with('success', 'تم الرفض');
    }
}
