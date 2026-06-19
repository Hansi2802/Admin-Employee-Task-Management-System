<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link rel="icon" type="image/png" href="{{ asset('admin/images/logo.jpg') }}">

    <link rel="stylesheet" href="{{ asset('admin/css/admin.css') }}">

    <!-- Font Awesome for eye icon -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
</head>

<body>

<div class="auth-wrap">
    <div class="auth-card">

        <img class="auth-logo" src="{{ asset('admin/images/logo.jpg') }}" alt="Admin Logo">

        <h1 class="auth-title">Admin Login</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif
<br>
        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required>
            </div><br>

            <div class="form-group password-group">
                <label class="form-label">Password</label>

                <div class="password-wrapper">

                    <input type="password" id="password" name="password" required>

                    <span class="toggle-password" onclick="togglePassword()">
                        <i id="eyeIcon" class="fa-solid fa-eye"></i>
                    </span>

                </div>

            </div><br>

            <center><button class="btn" type="submit">Login</button></center>

        </form>

    </div>
</div>

<script src="{{ asset('admin/js/login.js') }}"></script>

</body>
</html>