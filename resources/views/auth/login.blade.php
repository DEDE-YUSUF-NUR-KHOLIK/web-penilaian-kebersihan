<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Aplikasi Kebersihan</title>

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

        .login-card {
            backdrop-filter: blur(15px);
            background: rgba(255,255,255,0.15);
            padding: 40px;
            width: 380px;
            border-radius: 15px;
            color: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }

        .login-card h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-card input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: none;
            outline: none;
        }

        .login-card button {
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

        .login-card button:hover {
            background: #1b5e20;
        }

        .login-card a {
            color: #c8facc;
            font-size: 14px;
        }

        .extra {
            text-align: center;
            margin-top: 15px;
        }

    </style>
</head>
<body>

<div class="overlay">
    <div class="login-card">
        <h2>Login Admin / User</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">LOG IN</button>

            <div class="extra">
                <a href="{{ route('register') }}">Belum punya akun? Register</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
