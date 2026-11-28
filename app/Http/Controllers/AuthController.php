<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() //وظيفتها فقط عرض صفحة تسجيل الدخول.
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'admin',
            'status' => 'active',
        ])) {
            return back()->withErrors([
                'email' => 'Invalid credentials or unauthorized account.',
            ])->onlyInput('email'); //بتحتفظ بقيمة الإيميل المدخلة حتى ما يضطر المستخدم يكتبها مرة ثانية.
        }

        $request->session()->regenerate(); //بتغير رقم تعريف الجلسة بعد نجاح تسجيل الدخول، مع الاحتفاظ ببيانات الجلسة.

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate(); //بتحذف بيانات الجلسة الحالية وبتغير رقم تعريفها.

        $request->session()->regenerateToken();//تجديد رمز الحماية

        return redirect()->route('login');
    }
}