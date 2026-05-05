@extends('layouts.app')
@section('content')
    <div style="max-width: 550px; margin: 40px auto;">
        <div class="card" style="padding: 40px;">
            <h2 style="text-align: center; font-weight: 800; font-size: 1.8rem; margin-bottom: 10px;">Регистрация</h2>
            <p style="text-align: center; color: #718096; margin-bottom: 30px;">Станьте частью сообщества путешественников</p>

            @if($errors->any())
                <div style="background: #fff5f7; color: var(--danger); padding: 15px; border-radius: 12px; margin-bottom: 20px; font-size: 0.85rem;">
                    @foreach ($errors->all() as $error) <div>• {{ $error }}</div> @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div style="margin-bottom: 15px;">
                    <label style="font-weight: 600; font-size: 0.9rem;">ФИО</label>
                    <input type="text" name="fio" value="{{ old('fio') }}" required placeholder="Иванов Иван">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div>
                        <label style="font-weight: 600; font-size: 0.9rem;">Логин</label>
                        <input type="text" name="login" value="{{ old('login') }}" required placeholder="ivan_77">
                    </div>
                    <div>
                        <label style="font-weight: 600; font-size: 0.9rem;">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="mail@example.com">
                    </div>
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="font-weight: 600; font-size: 0.9rem;">Пароль</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <div style="margin-bottom: 30px;">
                    <label style="font-weight: 600; font-size: 0.9rem;">Подтверждение</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-blue" style="width: 100%; padding: 16px;">Создать аккаунт</button>
            </form>
        </div>
    </div>
@endsection
