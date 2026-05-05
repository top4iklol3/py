@extends('layouts.app')
@section('content')
    <div style="max-width: 450px; margin: 60px auto;">
        <div class="card" style="padding: 45px;">
            <h2 style="text-align: center; font-weight: 800; font-size: 1.8rem; margin-bottom: 10px;">С возвращением!</h2>
            <p style="text-align: center; color: #718096; margin-bottom: 35px;">Войдите, чтобы продолжить бронирование</p>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div style="margin-bottom: 20px;">
                    <label style="font-weight: 600; font-size: 0.9rem;">Логин</label>
                    <input type="text" name="login" required placeholder="Введите ваш логин">
                </div>
                <div style="margin-bottom: 30px;">
                    <label style="font-weight: 600; font-size: 0.9rem;">Пароль</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-blue" style="width: 100%; padding: 16px;">Войти в аккаунт</button>
            </form>

            <p style="text-align: center; margin-top: 25px; font-size: 0.9rem; color: #718096;">
                Впервые у нас? <a href="{{ route('register') }}" style="color: var(--primary); font-weight: 700; text-decoration: none;">Создать аккаунт</a>
            </p>
        </div>
    </div>
@endsection
