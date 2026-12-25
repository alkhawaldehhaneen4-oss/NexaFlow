<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }
    public function login(Request $request)
    {
        $request->validate([
            'student_id' => 'required|string',
            'password'   => 'required|string',
        ]);
        $user = User::where('student_id', $request->student_id)->first();
        if (!$user) {
            return back()->withErrors(['login' => 'المستخدم غير موجود.'])->withInput();
        }
        if (!Hash::check($request->password, $user->password_hash)) {
            return back()->withErrors(['login' => 'كلمة المرور غير صحيحة.'])->withInput();
        }
        Auth::login($user);
        if (method_exists($user, 'isStudent') && $user->isStudent()) {
            return redirect()->route('forms');
        }
        if (method_exists($user, 'isSupervisor') && $user->isSupervisor()) {
            return redirect()->route('doctor.dashboard');
        }
        Auth::logout();
        return back()->withErrors(['login' => 'نوع المستخدم غير صالح.']);
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
