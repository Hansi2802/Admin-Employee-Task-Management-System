<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;

final class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:60'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $admin = Admin::query()
            ->where('username', $data['username'])
            ->first();

        // ✅ plain password match (task-only)
        if (!$admin || $admin->password !== $data['password']) {
            return back()->withInput()->with('error', 'Invalid username or password.');
        }

        session([
            'admin_id'   => (int) $admin->id,
            'admin_name' => (string) $admin->name,
        ]);

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Welcome Admin!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_id', 'admin_name']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }
}