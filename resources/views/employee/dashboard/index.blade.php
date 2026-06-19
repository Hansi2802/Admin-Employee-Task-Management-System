@extends('employee.layout.app')

@section('title', 'Employee Dashboard')

@section('content')
<div class="card">
    <h2 style="margin:0 0 6px 0;">Dashboard</h2>
    <p style="margin:0;color:#6b7280;">Welcome, {{ session('employee_name') ?? 'Employee' }}</p>
</div>

<div class="card" style="margin-top:18px;">
    <h2 style="margin:0 0 8px 0;">My Tasks</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>S. No</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Due Date</th>
                </tr>
            </thead>
            <tbody>
            @forelse($tasks as $task)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->description ?: '-' }}</td>
                    <td>
                        @php
                            $statusClass = match($task->status) {
                                'pending' => 'status-pending',
                                'in_progress' => 'status-in-progress',
                                'completed' => 'status-completed',
                                default => '',
                            };
                        @endphp

                        <span class="status-badge {{ $statusClass }}">
                            {{ str_replace('_', ' ', ucfirst($task->status)) }}
                        </span>
                    </td>
                    <td>{{ $task->due_date ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No tasks assigned.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection