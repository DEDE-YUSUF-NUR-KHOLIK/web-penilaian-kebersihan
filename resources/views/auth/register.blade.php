<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Aplikasi Kebersihan</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: url('{{ asset("images/smk1.jpg") }}') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            background: rgba(0,0,0,0.5);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-card {
            backdrop-filter: blur(15px);
            background: rgba(255,255,255,0.15);
            padding: 40px;
            width: 380px;
            border-radius: 15px;
            color: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }

        .register-card h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .register-card input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: none;
            outline: none;
        }

        .register-card button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #2e7d32;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .register-card button:hover {
            background: #1b5e20;
        }

        .register-card a {
            color: #c8facc;
            font-size: 14px;
        }

        .extra {
            text-align: center;
            margin-top: 15px;
        }

        .error {
            color: #ffb3b3;
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 10px;
        }

    </style>
</head>
<body>

<div class="overlay">
    <div class="register-card">
        <h2>Register Akun</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <input type="password" name="password" placeholder="Password" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>

            <button type="submit">REGISTER</button>

            <div class="extra">
                <a href="{{ route('login') }}">Sudah punya akun? Login</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
