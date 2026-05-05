@extends('layouts.app')
@section('content')

    <div style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?q=80&w=2074'); background-size: cover; padding: 100px 20px; text-align: center; color: white; border-radius: 20px; margin-bottom: 40px;">
        <h1 style="font-size: 3rem; font-weight: 800; margin-bottom: 20px;">Путешествуйте без границ</h1>
        <p style="font-size: 1.2rem; margin-bottom: 30px;">Лучшие цены на авиабилеты по всему миру в одном месте</p>
        <a href="#tickets" class="btn btn-blue" style="padding: 15px 40px; font-size: 1.1rem;">Найти билет</a>
    </div>


    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 60px; text-align: center;">
        <div>

            <h3 style="font-weight: 700;">Мгновенная бронь</h3>
            <p style="color: #718096;">Билет приходит на почту сразу после оплаты в личном кабинете.</p>
        </div>
        <div>

            <h3 style="font-weight: 700;">Безопасность</h3>
            <p style="color: #718096;">Все платежи защищены современными протоколами шифрования.</p>
        </div>
        <div>

            <h3 style="font-weight: 700;">Все направления</h3>
            <p style="color: #718096;">Более 500 авиакомпаний-партнеров по всему земному шару.</p>
        </div>
    </div>

    <div style="margin-bottom: 40px;">
        <h1 style="font-size: 2.5rem; font-weight: 800; letter-spacing: -1px;">Куда полетим?</h1>
        <p style="color: #666;">Открой для себя лучшие предложения на сегодня</p>
    </div>

    <div class="grid">
        @forelse($tickets as $ticket)
            <div class="card" style="display: flex; flex-direction: column;">
                <div style="flex-grow: 1;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span style="background: #f0f7ff; color: var(--primary); padding: 5px 12px; border-radius: 10px; font-size: 0.75rem; font-weight: 700;">ECONOMY</span>
                        <span style="color: #cbd5e0; font-weight: 800;">#{{ $ticket->id }}</span>
                    </div>
                    <h3 style="font-size: 1.4rem; margin-bottom: 10px; font-weight: 700;">{{ $ticket->name }}</h3>
                    <p style="color: #718096; font-size: 0.9rem; margin-bottom: 20px;">{{ Str::limit($ticket->description, 80) }}</p>

                    <div style="background: #f8f9fd; padding: 15px; border-radius: 16px; margin-bottom: 20px;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                            <span style="font-size: 1.1rem;">🕒</span>
                            <span style="font-weight: 600; font-size: 0.95rem;">{{ \Carbon\Carbon::parse($ticket->flight_time)->format('H:i, d M') }}</span>
                        </div>
                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">
                            {{ number_format($ticket->price, 0, '.', ' ') }} ₽
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-outline" style="flex: 1;">Инфо</a>
                    <form action="{{ route('tickets.book', $ticket->id) }}" method="POST" style="flex: 2;">
                        @csrf
                        <button type="submit" class="btn btn-blue" style="width: 100%;">Купить билет</button>
                    </form>
                </div>
            </div>
        @empty
            <p>Рейсов пока нет.</p>
        @endforelse
    </div>
@endsection
