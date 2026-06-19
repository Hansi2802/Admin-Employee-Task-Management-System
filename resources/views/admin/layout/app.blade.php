<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin')</title>
    <link rel="icon" type="image/png" href="{{ asset('admin/images/logo.jpg') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/admin.css') }}">
</head>
<body>

<div class="admin-shell">

    <aside class="sidebar">
        <div class="brand">
            <img src="{{ asset('admin/images/logo.jpg') }}" alt="Logo">
            <div class="title">
                <strong>Admin Panel</strong>
                <span>Manage system</span>
            </div>
        </div>

        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.employee.index') }}" class="{{ request()->routeIs('admin.employee') ? 'active' : '' }}">Employee</a>
            <a href="{{ route('admin.task.index') }}" class="{{ request()->routeIs('admin.task') ? 'active' : '' }}">Task</a>
        </nav>
    </aside>

    <main class="main">
        <header class="header">
            <div class="user-menu">
                <a href="#" class="user-btn" data-admin-dropdown-btn>
                    <img src="{{ asset('admin/images/logo.jpg') }}" alt="Admin">
                    <div>
                        <div style="font-size:13px; font-weight:700;">Admin</div>
                        <div style="font-size:12px; color:#93a4c7;">Profile</div>
                    </div>
                    <div style="font-size:18px; opacity:.7;">▾</div>
                </a>

                <div class="dropdown" data-admin-dropdown>
                    <div class="name">{{ session('admin_name') ?? 'Admin' }}</div>

                    <form method="POST" action="{{ route('admin.logout') }}" data-logout-form>
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>
        </header>

        <section class="content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @yield('content')
        </section>
    </main>

</div>

<script src="{{ asset('admin/js/admin.js') }}"></script>
</body>
</html>