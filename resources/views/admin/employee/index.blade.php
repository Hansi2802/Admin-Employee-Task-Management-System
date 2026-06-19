@extends('admin.layout.app')

@section('title','Employee')

@section('content')
<div class="card">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
        <h2 style="margin:0;">Employee</h2>

        <a href="{{ route('admin.employee.create') }}"
           style="padding:10px 14px;border-radius:12px;border:1px solid rgba(255,255,255,.08);background:rgba(79,140,255,.15);">
            + Add Employee
        </a>
    </div>

    <div style="margin-top:14px;overflow:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="text-align:left;">
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">S. No</th>
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">Name</th>
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">Email</th>
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">Phone</th>
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">Department</th>
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">Edit</th>
                    <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.08);">Delete</th>
                </tr>
            </thead>
            <tbody>
            @forelse($employees as $emp)
                <tr>
                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">{{ $loop->iteration }}</td>
                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">{{ $emp->name }}</td>
                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">{{ $emp->email ?? '-' }}</td>
                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">{{ $emp->phone ?? '-' }}</td>
                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">{{ $emp->department ?? '-' }}</td>

                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">
                        <a href="{{ route('admin.employee.edit', $emp->id) }}"
                           style="padding:8px 10px;border-radius:10px;border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.02);">
                            Edit
                        </a>
                    </td>

                    <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06);">
                        <form method="POST" action="{{ route('admin.employee.delete', $emp->id) }}" class="deleteForm" style="display:inline;">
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
                    <td colspan="7" style="padding:12px;color:#93a4c7;">No employees found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
document.querySelectorAll('.deleteForm').forEach(form => {
    form.addEventListener('submit', function(e){
        if(!confirm('Delete this employee?')){
            e.preventDefault();
        }
    });
});
</script>
@endsection