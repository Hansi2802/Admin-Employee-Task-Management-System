<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Task;

final class EmployeeDashboardController extends Controller
{
    public function index()
    {
        $employeeId = (int) session('employee_id');

        $tasks = Task::query()
            ->where('employee_id', $employeeId)
            ->orderByDesc('id')
            ->get();

        return view('employee.dashboard.index', compact('tasks'));
    }
}