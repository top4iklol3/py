@extends('layouts.app')
@section('content')
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px;">
        <!-- Левая колонка: Инфо пользователя -->
        <div>
            <div class="card" style="text-align: center; position: sticky; top: 100px;">
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary), var(--success)); border-radius: 30px; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem; font-weight: 800; transform: rotate(-5deg);">
                    {{ substr($user->login, 0, 1) }}
                </div>
                <h2 style="font-weight: 800; margin-bottom: 5px;">{{ $user->fio }}</h2>
                <p style="color: #a0aec0; margin-bottom: 25px;">{{ $user->email }}</p>
                <div style="background: #f8f9fd; padding: 15px; border-radius: 16px; font-size: 0.9rem; font-weight: 600;">
                    Роль: {{ strtoupper($user->role) }}
                </div>
            </div>
        </div>

        <!-- Правая колонка: Мои билеты -->
        <div class="grid">
            @forelse($user->orders as $order)
                <div class="card" style="border-left: 5px solid var(--primary); margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h4 style="font-weight: 800; font-size: 1.1rem;">{{ $order->ticket->name }}</h4>
                            <p style="color: #718096; font-size: 0.85rem;">
                                📅 Вылет: {{ \Carbon\Carbon::parse($order->ticket->flight_time)->format('d.m.Y H:i') }}
                            </p>
                            <small style="color: #cbd5e0;">Номер заказа: #{{ $order->id }}</small>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: 800; color: var(--primary);">{{ number_format($order->ticket->price, 0, '.', ' ') }} ₽</div>
                            <span style="font-size: 0.7rem; color: var(--success); font-weight: 700;">● ПОДТВЕРЖДЕНО</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card" style="text-align: center; color: #a0aec0;">
                    <p>У вас пока нет активных заказов.</p>
                    <a href="{{ route('home') }}" style="color: var(--primary); text-decoration: none; font-weight: 700;">Найти билеты</a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
