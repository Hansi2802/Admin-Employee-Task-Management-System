@extends('admin.layout.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="card">
        <h2 style="margin:0 0 8px 0;">Dashboard</h2>
        <p style="margin:0; color:#93a4c7;">Welcome, {{ session('admin_name') ?? 'Admin' }}.</p>
    </div>
@endsection