<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Kebersihan Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;

            background-image: url("{{ asset('images/smk1.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: -1;
        }
            .navbar {
            background-color: rgba(46, 125, 50, 0.85); /* agak transparan */
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            backdrop-filter: blur(6px);
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 70px);
        }

        /* 🔥 CARD BLUR KACA */
        .card {
            background: rgba(255, 255, 255, 0.25); /* transparan */
            padding: 40px;
            width: 450px;
            text-align: center;
            border-radius: 15px;

            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);

            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .card h1 {
            margin-bottom: 15px;
            color: #000;
        }

        .card p {
            margin-bottom: 25px;
            color: #111;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .btn-login {
            background-color: #2e7d32;
            color: white;
        }

        .btn-register {
            background-color: rgba(255, 255, 255, 0.7);
            color: #333;
            margin-left: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }
        .navbar {
    background-color: #2e7d32;
    padding: 8px 30px;   /* ← diperkecil (sebelumnya 15px) */
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
    height: 55px;        /* ← kunci tinggi navbar */
}


.nav-left {
    font-size: 18px;
    letter-spacing: 1px;
}

.nav-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.nav-link {
    color: white;
    text-decoration: none;
    font-weight: bold;
}

.logout-form {
    margin: 0;
}

.logout-btn {
    background: none;
    border: none;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

/* ANIMASI SAPU */
.sapu-anim {
    width: 65px;
    height: auto;
    cursor: pointer;
    animation: sapuNaikTurun 2s ease-in-out infinite;
}

@keyframes sapuNaikTurun {
    0% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
    100% { transform: translateY(0); }
}

.navbar-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo-navbar {
    width: 40px;
    height: auto;
}

.navbar-title {
    font-size: 18px;
    font-weight: bold;
    letter-spacing: 1px;
}

.gif-login {
    width: 80px;      /* bisa ubah jadi 35px kalau mau lebih kecil */
    height: auto;
    vertical-align: middle;
}

    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <div class="navbar">
        <div class="navbar-left">
        <img src="{{ asset('images/logo.jpg') }}" alt="Logo SMKN 1 MAJA" class="logo-navbar">
        <span class="navbar-title">SMKN 1 MAJA</span>
        </div>


        <div class="nav-right">
            @auth
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>

                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" title="Klik untuk Login">
                <img src="https://www.gambaranimasi.org/data/media/1095/animasi-bergerak-bersih-bersih-0021.gif"
                alt="Animasi Bersih"
                class="gif-login">
                </a>
            @endauth
        </div>
    </div>


    {{-- CONTENT --}}
    <div class="container">
        <div class="card">
            <h1>Penilaian Kebersihan Kelas SMKN 1 MAJA</h1>
            <p>
                Sistem penilaian kebersihan kelas berbasis web
                yang dapat di akses dengan mudah
            </p>

            @guest
                <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                <a href="{{ route('register') }}" class="btn btn-register">Register</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-login">
                    Masuk Dashboard
                </a>
            @endguest
        </div>
    </div>

</body>
</html>
