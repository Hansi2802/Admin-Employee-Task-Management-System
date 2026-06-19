<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Http\Request;

final class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::query()
            ->with(['employee:id,name'])
            ->orderByDesc('id')
            ->get();

        return view('admin.task.index', compact('tasks'));
    }

    public function create()
    {
        $employees = Employee::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.task.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'title'       => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:pending,in_progress,completed'],
            'due_date'    => ['nullable', 'date'],
        ]);

        Task::create($data);

        return redirect()->route('admin.task.index')->with('success', 'Task added successfully.');
    }

    public function edit(int $id)
    {
        $task = Task::query()->findOrFail($id);

        $employees = Employee::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.task.edit', compact('task', 'employees'));
    }

    public function update(Request $request, int $id)
    {
        $task = Task::query()->findOrFail($id);

        $data = $request->validate([
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'title'       => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:pending,in_progress,completed'],
            'due_date'    => ['nullable', 'date'],
        ]);

        $task->update($data);

        return redirect()->route('admin.task.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(int $id)
    {
        Task::query()->findOrFail($id)->delete();

        return redirect()->route('admin.task.index')->with('success', 'Task deleted successfully.');
    }
}