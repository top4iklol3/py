@extends('layouts.app')

@section('content')
    <div style="max-width: 900px; margin: 0 auto; line-height: 1.6;">
        <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 30px;">О компании FlyBuy</h1>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; margin-bottom: 50px;">
            <div>
                <p style="margin-bottom: 20px;">
                    Мы начали свой путь в 2024 году с одной простой целью: сделать процесс покупки авиабилетов максимально прозрачным и быстрым.
                </p>
                <p>
                    Сегодня <strong>FlyBuy</strong> — это не просто сайт, а технологичная платформа, которой доверяют тысячи путешественников. Мы верим, что технологии должны помогать людям открывать мир, а не создавать сложности.
                </p>
            </div>
            <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?q=80&w=2070" style="width: 100%; border-radius: 15px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
        </div>

        <div style="background: #f7fafc; padding: 40px; border-radius: 20px;">
            <h2 style="font-weight: 700; margin-bottom: 20px;">Наши показатели</h2>
            <div style="display: flex; justify-content: space-around; text-align: center;">
                <div>
                    <div style="font-size: 2rem; font-weight: 800; color: #3182ce;">10k+</div>
                    <div style="color: #718096;">Клиентов</div>
                </div>
                <div>
                    <div style="font-size: 2rem; font-weight: 800; color: #3182ce;">150+</div>
                    <div style="color: #718096;">Маршрутов</div>
                </div>
                <div>
                    <div style="font-size: 2rem; font-weight: 800; color: #3182ce;">24/7</div>
                    <div style="color: #718096;">Поддержка</div>
                </div>
            </div>
        </div>
    </div>
@endsection
