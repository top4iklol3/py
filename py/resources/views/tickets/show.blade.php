@extends('layouts.app')
@section('content')
    <div style="max-width: 900px; margin: 0 auto;">
        <div class="card" style="padding: 0; overflow: hidden;">
            <div style="background: linear-gradient(135deg, var(--primary), var(--primary-light)); padding: 60px 40px; color: white;">
                <a href="{{ route('home') }}" style="color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.9rem;">← Назад ко всем рейсам</a>
                <h1 style="font-size: 2.5rem; font-weight: 800; margin-top: 15px;">{{ $ticket->name }}</h1>
            </div>

            <div style="padding: 40px; display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
                <div>
                    <h3 style="margin-bottom: 15px; font-weight: 700;">О рейсе</h3>
                    <p style="color: #4a5568; font-size: 1.1rem; line-height: 1.8;">{{ $ticket->description ?? 'Описание для данного рейса пока не добавлено.' }}</p>

                    <div style="margin-top: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div style="background: #f8f9fd; padding: 20px; border-radius: 20px;">
                            <small style="color: #a0aec0; text-transform: uppercase; font-weight: 700;">Посадка до</small>
                            <div style="font-weight: 700; margin-top: 5px;">{{ $ticket->departure_time }}</div>
                        </div>
                        <div style="background: #f8f9fd; padding: 20px; border-radius: 20px;">
                            <small style="color: #a0aec0; text-transform: uppercase; font-weight: 700;">Прибытие</small>
                            <div style="font-weight: 700; margin-top: 5px;">{{ $ticket->arrival }}</div>
                        </div>
                    </div>
                </div>

                <div style="background: #fff; border: 2px solid #f0f2f5; padding: 30px; border-radius: 24px; height: fit-content;">
                    <div style="text-align: center; margin-bottom: 25px;">
                        <span style="color: #a0aec0; font-size: 0.9rem;">Итоговая стоимость</span>
                        <div style="font-size: 2rem; font-weight: 800; color: var(--primary);">{{ number_format($ticket->price, 0, '.', ' ') }} ₽</div>
                    </div>

                    <form action="{{ route('tickets.book', $ticket->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-blue" style="width: 100%; padding: 18px;">Забронировать</button>
                    </form>
                    <p style="text-align: center; font-size: 0.75rem; color: #a0aec0; margin-top: 15px;">Нажимая кнопку, вы соглашаетесь с правилами авиакомпании</p>
                </div>
            </div>
        </div>
    </div>
@endsection
