<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar - SIPRA</title>

    {{-- Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- CSS Register --}}
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>

<body>

    {{-- Overlay background --}}
    <div class="overlay"></div>

    {{-- Logo tengah atas --}}
<div class="logo-sipra">
    <img src="{{ asset('images/logo.png') }}" alt="Logo Rajeg Bersatu">
</div>

    {{-- Tab Login & Daftar --}}
    <div class="auth-tabs">

        <a href="{{ route('login') }}" class="tab login-tab">
            Login
        </a>

        <a href="{{ route('register') }}" class="tab register-tab active">
            Daftar
        </a>

    </div>

    {{-- Judul Register --}}
<div class="register-page-title">
    <h2>DAFTAR AKUN</h2>
    <p>Buat akun baru untuk mengakses SIPRA</p>
</div>

<div class="register-card">

{{-- Card Register --}}
    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        {{-- Nama --}}
        <div class="input-group">
            <span class="input-icon">
                <i class="bi bi-person-fill"></i>
            </span>
            <input type="text" name="name"
                placeholder="Nama"
                value="{{ old('name') }}"
                required>
        </div>

        {{-- Email --}}
        <div class="input-group">
            <span class="input-icon">
                <i class="bi bi-envelope-fill"></i>
            </span>
            <input type="email" name="email"
                placeholder="Email"
                value="{{ old('email') }}"
                required>
        </div>

        {{-- Password --}}
        <div class="input-group">
            <span class="input-icon">
                <i class="bi bi-key-fill"></i>
            </span>
            <input type="password" name="password"
                placeholder="Password"
                required>
</div>

                {{-- Konfirmasi Password --}}
<div class="input-group">
    <span class="input-icon">
        <i class="bi bi-key-fill"></i>
    </span>
    <input type="password"
        name="password_confirmation"
        placeholder="Konfirmasi Password"
        required>
</div>

        @error('password')
            <small class="error-message">{{ $message }}</small>
        @enderror

        {{-- Tombol --}}
        <button type="submit" class="btn-daftar">
            Daftar
        </button>

    </form>
</div>

    {{-- Footer --}}
    <div class="version">
        Version 1.0
    </div>
    <div class="copyright">
        © 2026 Perpustakaan Desa Rajeg Bersatu
    </div>

</body>
</html>