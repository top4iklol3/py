@extends('layouts.app')
@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h2 style="font-weight: 800; font-size: 1.8rem;">Управление рейсами</h2>
            <a href="{{ route('admin.tickets.create') }}" class="btn btn-blue">+ Добавить рейс</a>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px;">
                <thead>
                <tr style="text-align: left; color: #a0aec0; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">
                    <th style="padding: 10px 20px;">Рейс</th>
                    <th style="padding: 10px 20px;">Цена</th>
                    <th style="padding: 10px 20px;">Дата</th>
                    <th style="padding: 10px 20px; text-align: right;">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($tickets as $ticket)
                    <tr style="background: #fdfdfd; border-radius: 16px; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                        <td style="padding: 20px; border-radius: 16px 0 0 16px; font-weight: 700;">{{ $ticket->name }}</td>
                        <td style="padding: 20px; color: var(--primary); font-weight: 700;">{{ $ticket->price }} ₽</td>
                        <td style="padding: 20px; color: #718096;">{{ $ticket->flight_time }}</td>
                        <td style="padding: 20px; border-radius: 0 16px 16px 0; text-align: right; display: flex; gap: 10px; justify-content: flex-end;">
                            <a href="{{ route('admin.tickets.edit', $ticket->id) }}" class="btn btn-outline" style="padding: 8px 15px; font-size: 0.8rem;">Изменить</a>
                            <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-red" style="padding: 8px 15px; font-size: 0.8rem;">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
