@extends('layouts.app')

@section('content')
    <div style="max-width: 800px; margin: 0 auto;">
        <div class="card">
            <div style="margin-bottom: 25px;">
                <h2 style="font-weight: 800; font-size: 1.8rem;">Добавить новый рейс</h2>
                <p style="color: #718096;">Заполните все данные, чтобы билет появился в поиске</p>
            </div>

            @if ($errors->any())
                <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
                    <ul style="margin-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('tickets.store') }}" method="POST">
                @csrf

                {{-- Название рейса --}}
                <div style="margin-bottom: 20px;">
                    <label style="font-weight: 600; font-size: 0.9rem;">Маршрут (Название)</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Напр: Москва (SVO) — Дубай (DXB)" required>
                </div>

                {{-- Описание --}}
                <div style="margin-bottom: 20px;">
                    <label style="font-weight: 600; font-size: 0.9rem;">Описание рейса</label>
                    <textarea name="description" rows="4" placeholder="Укажите тип самолета, количество пересадок или правила багажа">{{ old('description') }}</textarea>
                </div>

                {{-- Сетка для числовых данных и времени --}}
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="font-weight: 600; font-size: 0.9rem;">Цена билета (₽)</label>
                        <input type="number" name="price" value="{{ old('price') }}" placeholder="45000" required>
                    </div>
                    <div>
                        <label style="font-weight: 600; font-size: 0.9rem;">Время в пути</label>
                        <input type="time" name="flight_time" value="{{ old('flight_time') }}" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                    <div>
                        <label style="font-weight: 600; font-size: 0.9rem;">Время прибытия</label>
                        <input type="datetime-local" name="arrival" value="{{ old('arrival') }}" required>
                    </div>
                    <div>
                        <label style="font-weight: 600; font-size: 0.9rem;">Конец посадки (Gate Close)</label>
                        <input type="datetime-local" name="departure_time" value="{{ old('departure_time') }}" required>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; border-top: 1px solid #edf2f7; pt-25px; padding-top: 25px;">
                    <button type="submit" class="btn btn-blue" style="flex: 2; padding: 16px;">
                        🚀 Опубликовать рейс
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline" style="flex: 1; padding: 16px;">
                        Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
