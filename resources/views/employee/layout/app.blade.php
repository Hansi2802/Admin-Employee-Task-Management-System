<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Employee')</title>
    <link rel="icon" type="image/png" href="{{ asset('employee/images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('employee/css/employee.css') }}">
</head>
<body>

<div class="employee-shell">
    <aside class="sidebar">
        <div class="brand">
            <img src="{{ asset('admin/images/logo.jpg') }}" alt="Logo">
            <div class="title">
                <strong>Employee Panel</strong>
                <span>Task Portal</span>
            </div>
        </div>

        <nav class="nav">
            <a href="{{ route('employee.dashboard') }}" class="{{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
        </nav>
    </aside>

    <main class="main">
        <header class="header">
            <div class="user-menu">
                <a href="#" class="user-btn" data-employee-dropdown-btn>
                    <img src="{{ asset('employee/images/logo.png') }}" alt="Employee">
                    <div>
                        <div style="font-size:13px;font-weight:700;">Employee</div>
                        <div style="font-size:12px;color:#6b7280;">Profile</div>
                    </div>
                    <div style="font-size:18px;">▾</div>
                </a>

                <div class="dropdown" data-employee-dropdown>
                    <div class="name">{{ session('employee_name') ?? 'Employee' }}</div>

                    <form method="POST" action="{{ route('employee.logout') }}" data-logout-form>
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

<script src="{{ asset('employee/js/employee.js') }}"></script>
</body>
</html>