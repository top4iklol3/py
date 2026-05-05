<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyTickets — Твой полет начинается здесь</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --success: #4cc9f0;
            --danger: #f72585;
            --dark: #2b2d42;
            --bg: #f8f9fd;
            --card-bg: #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }

        body { background-color: var(--bg); color: var(--dark); line-height: 1.6; }

        /* Стеклянная навигация */
        nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 1.2rem 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
            letter-spacing: -1.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links { display: flex; gap: 25px; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--dark); font-weight: 500; font-size: 0.95rem; transition: 0.3s; }
        .nav-links a:hover { color: var(--primary); }

        .container { max-width: 1200px; margin: 2.5rem auto; padding: 0 20px; }

        /* Общие стили карточек */
        .card {
            background: var(--card-bg);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.04);
            border: 1px solid rgba(0,0,0,0.02);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        /* Кнопки */
        .btn {
            padding: 12px 24px;
            border-radius: 14px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
            font-size: 0.95rem;
        }
        .btn-blue { background: var(--primary); color: #fff; box-shadow: 0 8px 20px rgba(67, 97, 238, 0.25); }
        .btn-blue:hover { background: var(--primary-light); transform: translateY(-2px); }
        .btn-outline { border: 2px solid #edf2f7; background: transparent; color: var(--dark); }
        .btn-outline:hover { background: #f8f9fd; }

        /* Формы */
        input, textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #f0f2f5;
            border-radius: 14px;
            background: #fdfdfd;
            font-size: 1rem;
            transition: 0.3s;
            margin-top: 8px;
        }
        input:focus { outline: none; border-color: var(--primary); background: #fff; }

        .alert {
            padding: 15px 25px;
            background: #d1fae5;
            color: #065f46;
            border-radius: 16px;
            margin-bottom: 25px;
            font-weight: 500;
            border-left: 6px solid var(--success);
        }

        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 30px; }
    </style>
</head>
<body>
<nav>
    <a href="{{ route('home') }}" class="logo"><span>✈</span> FLY.TICKET</a>
    <div class="nav-links">

        <a href="{{ route('home') }}">Главная</a>
        <a href="{{ route('tickets.index') }}">Билеты</a>
        <a href="{{ route('about') }}">О нас</a>

        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" style="color: var(--danger);">Админ-панель</a>
            @endif
            <a href="{{ route('profile') }}">Профиль</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" style="background:none; border:none; color:var(--danger); cursor:pointer; font-weight:600; margin-left:10px;">Выход</button>
            </form>
        @else
            <a href="{{ route('login') }}">Вход</a>
            <a href="{{ route('register') }}" class="btn btn-blue" style="color:white; padding: 8px 20px;">Регистрация</a>
        @endauth
    </div>
</nav>

<div class="container">
    @if(session('success')) <div class="alert">{{ session('success') }}</div> @endif
    @yield('content')
</div>
</body>
</html>
