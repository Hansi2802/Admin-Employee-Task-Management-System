<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

final class EmployeeAuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('employee_id')) {
            return redirect()->route('employee.dashboard');
        }

        return view('employee.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $employee = Employee::query()
            ->where('email', $data['email'])
            ->first();

        if (!$employee || $employee->password !== $data['password']) {
            return back()->withInput()->with('error', 'Invalid email or password.');
        }

        session([
            'employee_id'   => (int) $employee->id,
            'employee_name' => (string) $employee->name,
        ]);

        $request->session()->regenerate();

        return redirect()->route('employee.dashboard')->with('success', 'Welcome Employee!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['employee_id', 'employee_name']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('employee.login')->with('success', 'Logged out successfully.');
    }
}