<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

final class EmployeeAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('employee_id')) {
            return redirect()->route('employee.login')->with('error', 'Please login first.');
        }

        return $next($request);
    }
}