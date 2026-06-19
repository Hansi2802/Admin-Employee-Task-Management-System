@extends('admin.layout.app')

@section('title','Task')

@section('content')
<div class="card">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
        <h2 style="margin:0;">Task</h2>

        <a href="{{ route('admin.task.create') }}"
           style="padding:10px 14px;border-radius:12px;border:1px solid rgba(255,255,255,.08);background:rgba(79,140,255,.15);">
            + Add Task
        </a>
    </div>

    <div style="margin-top:14px;overflow:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="text-align:left;">
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">S. No</th>
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">Employee</th>
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">Title</th>
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">Status</th>
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">Due Date</th>
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">Edit</th>
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">Delete</th>
                </tr>
            </thead>
            <tbody>
            @forelse($tasks as $t)
                <tr>
                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">{{ $loop->iteration }}</td>
                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">
                        {{ $t->employee?->name ?? 'Not Assigned' }}
                    </td>
                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">{{ $t->title }}</td>
                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06); text-transform:capitalize;">
                        {{ str_replace('_',' ', $t->status) }}
                    </td>
                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">
                        {{ $t->due_date ?? '-' }}
                    </td>

                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">
                        <a href="{{ route('admin.task.edit', $t->id) }}"
                           style="padding:8px 10px;border-radius:10px;border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.02);">
                            Edit
                        </a>
                    </td>

                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">
                        <form method="POST" action="{{ route('admin.task.delete', $t->id) }}" class="deleteTaskForm" style="display:inline;">
                            @csrf
                            <button type="submit"
                                style="padding:8px 10px;border-radius:10px;border:1px solid rgba(255,70,70,.25);background:rgba(255,70,70,.08);color:#fff;cursor:pointer;">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding:12px;color:#93a4c7;">No tasks found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
document.querySelectorAll('.deleteTaskForm').forEach(form => {
    form.addEventListener('submit', function(e){
        if(!confirm('Delete this task?')){
            e.preventDefault();
        }
    });
});
</script>
@endsection