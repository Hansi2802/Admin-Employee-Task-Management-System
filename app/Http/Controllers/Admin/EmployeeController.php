<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

final class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::query()
            ->orderByDesc('id')
            ->get();

        return view('admin.employee.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employee.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:120'],
            'password'   => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:150', 'unique:employees,email'],
            'phone'      => ['nullable', 'string', 'max:30'],
            'department' => ['nullable', 'string', 'max:120'],
        ]);

        Employee::create($data);

        return redirect()->route('admin.employee.index')->with('success', 'Employee added successfully.');
    }

    public function edit(int $id)
    {
        $employee = Employee::query()->findOrFail($id);

        return view('admin.employee.edit', compact('employee'));
    }

    public function update(Request $request, int $id)
    {
        $employee = Employee::query()->findOrFail($id);

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:120'],
            'password'   => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:150', 'unique:employees,email,' . $id],
            'phone'      => ['nullable', 'string', 'max:30'],
            'department' => ['nullable', 'string', 'max:120'],
        ]);

        $employee->update($data);

        return redirect()->route('admin.employee.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(int $id)
    {
        $employee = Employee::query()->findOrFail($id);
        $employee->delete();

        return redirect()->route('admin.employee.index')->with('success', 'Employee deleted successfully.');
    }
}