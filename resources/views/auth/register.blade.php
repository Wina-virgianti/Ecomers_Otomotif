<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - {{ config('app.name', 'Laravel') }}</title>

    <link href="{{ asset('bootstrap/font/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }
        .login-container {
            display: flex;
            min-height: 100vh;
        }
        .login-left {
            flex: 1;
            background: linear-gradient(135deg,rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.95)),
            url("/images/bg-wooin.jpg");

            background-size: cover;
            background-position: center;
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .login-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 3rem;
        }
        .login-logo-icon {
            width: 50px;
            height: 50px;
            background: #f97316;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }
        .login-logo-text h1 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
        }
        .login-logo-text p {
            margin: 0;
            font-size: 0.875rem;
            opacity: 0.9;
        }
        .login-hero h2 {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }
        .login-hero p {
            font-size: 1.125rem;
            opacity: 0.9;
            margin-bottom: 3rem;
        }
        .login-stats {
            display: flex;
            gap: 3rem;
        }
        .stat-item h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
        }
        .stat-item p {
            margin: 0;
            opacity: 0.8;
        }
        .login-right {
            flex: 1;
            padding: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            overflow-y: auto;
        }
        .login-form-wrapper {
            width: 100%;
            max-width: 450px;
        }
        .login-form-wrapper h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        .login-form-wrapper .subtitle {
            color: #64748b;
            margin-bottom: 2rem;
        }
        .form-group {
            margin-bottom: 1.25rem;
        }
        .form-label {
            display: block;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.5rem;
        }
        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            padding-left: 3rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s;
        }
        .form-control:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }
        .input-wrapper {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        .btn-register {
            width: 100%;
            padding: 0.875rem;
            background: #f97316;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .btn-register:hover {
            background: #ea580c;
        }
        .divider {
            text-align: center;
            margin: 1.5rem 0;
            color: #94a3b8;
        }
        .text-center a {
            color: #f97316;
            text-decoration: none;
            font-weight: 500;
        }
        .text-center a:hover {
            text-decoration: underline;
        }
        .back-home {
            text-align: center;
            margin-top: 1.5rem;
        }
        .back-home a {
            color: #64748b;
            text-decoration: none;
        }
        @media (max-width: 968px) {
            .login-left {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Side -->
        <div class="login-left">
            <div>
                <div class="login-logo">
                    <div class="login-logo-icon p-0" style="background: none; padding: 0;">
                        <img src="/images/wnn.png" alt="Logo Wooin" style="width: 50px; height: 50px; object-fit: contain; border-radius: 12px;" />
                    </div>
                    <div class="login-logo-text">
                        <h1>{{ config('app.name', 'STARION PT WOOIN') }}</h1>
                    </div>
                </div>

                <div class="login-hero">
                    <h2>Bergabung Bersama Kami</h2>
                    <p>Bergabunglah bersama PT Starion Wooin untuk mendapatkan akses ke informasi produk, pemesanan, dan layanan terbaik kami.</p>
                </div>
            </div>

            <div class="login-stats">
                <div class="stat-item">
                    <h3>15+</h3>
                    <p>Tahun Pengalaman</p>
                </div>
                <div class="stat-item">
                    <h3>10K+</h3>
                    <p>Pengguna Aktif</p>
                </div>
                <div class="stat-item">
                    <h3>1000+</h3>
                    <p>Perusahaan</p>
                </div>
            </div>
        </div>

        <!-- Right Side -->
        <div class="login-right">
            <div class="login-form-wrapper">
                <h2>Buat Akun Baru</h2>
                <p class="subtitle">Isi data diri Anda untuk mendaftar</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="form-group">
                        <label class="form-label" for="name">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <i class="bi bi-person input-icon"></i>
                            <input
                                id="name"
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                placeholder="Masukkan nama lengkap"
                            >
                        </div>
                        <x-input-error :messages="$errors->get('name')" />
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <div class="input-wrapper">
                            <i class="bi bi-envelope input-icon"></i>
                            <input
                                id="email"
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="nama@email.com"
                            >
                        </div>
                        <x-input-error :messages="$errors->get('email')" />
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-wrapper">
                            <i class="bi bi-lock input-icon"></i>
                            <input
                                id="password"
                                type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                name="password"
                                required
                                placeholder="Minimal 8 karakter"
                            >
                        </div>
                        <x-input-error :messages="$errors->get('password')" />
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <div class="input-wrapper">
                            <i class="bi bi-lock-fill input-icon"></i>
                            <input
                                id="password_confirmation"
                                type="password"
                                class="form-control"
                                name="password_confirmation"
                                required
                                placeholder="Ulangi password"
                            >
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-register">
                        <span>Daftar Sekarang</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>

                    <div class="divider">atau</div>

                    <div class="text-center">
                        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                    </div>

                    <div class="back-home">
                        <a href="/">
                            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
