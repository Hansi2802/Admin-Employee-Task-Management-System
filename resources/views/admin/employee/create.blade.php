@extends('admin.layout.app')

@section('title','Add Employee')

@section('content')
<div class="card" style="max-width:700px;">

    <h2 style="margin:0 0 12px 0;">Add Employee</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.employee.store') }}">
        @csrf

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="text" name="password" value="{{ old('password') }}" required>
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </div>

        <div class="form-group">
            <label>Department</label>
            <input type="text" name="department" value="{{ old('department') }}">
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:12px;">
            <a href="{{ route('admin.employee.index') }}"
               style="padding:10px 14px;border-radius:12px;border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.02);">
                Back
            </a>
            <button class="btn" type="submit" style="width:auto;padding:10px 16px;">Save</button>
        </div>
    </form>

</div>
@endsection