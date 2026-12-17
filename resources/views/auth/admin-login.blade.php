<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login - IBEX Rainwear</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f3f3;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
            padding: 20px;
        }

        .login-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.10);
        }

        .logo {
            text-align: center;
            margin-bottom: 10px;
        }

        .logo h1 {
            font-size: 32px;
            font-weight: 900;
            letter-spacing: 3px;
            color: #111111;
        }

        .logo span {
            color: #e00000;
        }

        .subtitle {
            text-align: center;
            color: #777777;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .admin-label {
            display: inline-block;
            background: #111111;
            color: #ffffff;
            font-size: 11px;
            font-weight: bold;
            padding: 6px 12px;
            border-radius: 20px;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 700;
            color: #222222;
        }

        .form-group input {
            width: 100%;
            height: 48px;
            border: 1px solid #dddddd;
            border-radius: 8px;
            padding: 0 14px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #111111;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.05);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            font-size: 13px;
            color: #555555;
        }

        .remember input {
            width: 16px;
            height: 16px;
        }

        .login-button {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 8px;
            background: #111111;
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #e00000;
        }

        .error-box {
            background: #fff1f1;
            border: 1px solid #ffcccc;
            color: #c00000;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .success-box {
            background: #effff3;
            border: 1px solid #bde8c8;
            color: #16752c;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #666666;
            text-decoration: none;
            font-size: 13px;
        }

        .back-link:hover {
            color: #e00000;
        }

        .footer {
            text-align: center;
            margin-top: 22px;
            color: #999999;
            font-size: 11px;
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <div class="logo">
            <h1>IBEX<span>.</span></h1>
        </div>

        <div class="subtitle">
            Rainwear Management System
        </div>

        <div class="admin-label">
            ADMIN PANEL
        </div>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="success-box">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf

            <div class="form-group">
                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email admin"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <label class="remember">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                >

                <span>Ingat saya</span>
            </label>

            <button
                type="submit"
                class="login-button"
            >
                LOGIN ADMIN
            </button>
        </form>

        <a
            href="{{ route('login') }}"
            class="back-link"
        >
            ← Login sebagai Member
        </a>

    </div>

    <div class="footer">
        © {{ date('Y') }} IBEX Rainwear. All rights reserved.
    </div>

</div>

</body>
</html>
