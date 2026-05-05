@extends('layouts.app')
@section('content')
    <div style="max-width: 800px; margin: 0 auto;">
        <div class="card" style="border-top: 5px solid var(--primary);">
            <h2 style="font-weight: 800; margin-bottom: 25px;">Редактирование рейса #{{ $ticket->id }}</h2>
            <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
                @csrf @method('PUT')
                <div style="margin-bottom: 20px;">
                    <label style="font-weight: 600;">Название</label>
                    <input type="text" name="name" value="{{ $ticket->name }}" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="font-weight: 600;">Цена (₽)</label>
                        <input type="number" name="price" value="{{ $ticket->price }}" required>
                    </div>
                    <div>
                        <label style="font-weight: 600;">Дата и время вылета</label>
                        <input type="datetime-local" name="flight_time" value="{{ date('Y-m-d\TH:i', strtotime($ticket->flight_time)) }}" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-blue" style="width: 100%;">Обновить данные</button>
            </form>
        </div>
    </div>
@endsection
