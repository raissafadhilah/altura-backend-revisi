<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::where('username', $request->username)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            session(['admin_id' => $admin->id]);
            return redirect()->route('admin.gunung.index');
        }

        return back()->withErrors(['error' => 'Username atau password salah.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_id');
        $request->session()->flush();

        return redirect()->route('admin.login')->with('success', 'Anda telah logout.');
    }
}
