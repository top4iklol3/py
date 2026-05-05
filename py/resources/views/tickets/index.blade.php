@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 30px;">
        <h1 style="font-weight: 800; font-size: 2rem;">Доступные рейсы</h1>
        <p style="color: #718096;">Выберите подходящий билет и отправляйтесь в путешествие</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px;">
        @forelse($tickets as $ticket)
            {{-- Показываем только те билеты, которые еще никто не купил (если у тебя логика 1 билет = 1 место) --}}
            @if(!$ticket->orders_count)
                <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span style="background: #ebf4ff; color: #3182ce; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">
                            Авиарейс
                        </span>
                            <span style="font-weight: 800; color: var(--primary); font-size: 1.2rem;">
                            {{ number_format($ticket->price, 0, '.', ' ') }} ₽
                        </span>
                        </div>

                        <h3 style="font-weight: 700; margin-bottom: 10px; line-height: 1.3;">{{ $ticket->name }}</h3>

                        <div style="font-size: 0.85rem; color: #718096; margin-bottom: 20px;">
                            <div style="margin-bottom: 5px;">📅 Вылет: {{ \Carbon\Carbon::parse($ticket->flight_time)->format('d.m.Y H:i') }}</div>
                            <div>🛬 Прибытие: {{ \Carbon\Carbon::parse($ticket->arrival)->format('d.m.Y H:i') }}</div>
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px; margin-top: 20px;">
                        <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-outline" style="flex: 1; text-align: center; text-decoration: none; font-size: 0.9rem;">
                            Детали
                        </a>
                        <form action="{{ route('tickets.book', $ticket->id) }}" method="POST" style="flex: 1;">
                            @csrf
                            <button type="submit" class="btn btn-blue" style="width: 100%; font-size: 0.9rem;">Купить</button>
                        </form>
                    </div>
                </div>
            @endif
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
                <p style="color: #a0aec0;">К сожалению, доступных рейсов пока нет.</p>
            </div>
        @endforelse
    </div>
@endsection
