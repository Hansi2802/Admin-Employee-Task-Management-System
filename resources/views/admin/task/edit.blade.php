@extends('admin.layout.app')

@section('title','Edit Task')

@section('content')
<div class="card" style="max-width:800px;">

    <h2 style="margin:0 0 12px 0;">Edit Task</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.task.update', $task->id) }}">
        @csrf

        <div class="form-group">
            <label>Assign Employee</label>
            <select name="employee_id" style="width:100%;padding:11px 12px;border-radius:12px;border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.03);color:#e8eeff;">
                <option value="">-- Not Assigned --</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}"
                        {{ (string)old('employee_id', (string)$task->employee_id) === (string)$emp->id ? 'selected' : '' }}>
                        {{ $emp->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $task->title) }}" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"
                style="width:100%;padding:11px 12px;border-radius:12px;border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.03);color:#e8eeff;">{{ old('description', $task->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" style="width:100%;padding:11px 12px;border-radius:12px;border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.03);color:#e8eeff;">
                <option value="pending" {{ old('status',$task->status)==='pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ old('status',$task->status)==='in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed" {{ old('status',$task->status)==='completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>

        <div class="form-group">
            <label>Due Date</label>
            <input type="date" name="due_date" value="{{ old('due_date', $task->due_date) }}">
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:12px;">
            <a href="{{ route('admin.task.index') }}"
               style="padding:10px 14px;border-radius:12px;border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.02);">
                Back
            </a>
            <button class="btn" type="submit" style="width:auto;padding:10px 16px;">Update</button>
        </div>

    </form>

</div>
@endsection