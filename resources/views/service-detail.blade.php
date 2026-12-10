<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{{ $service->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container" style="max-width: 900px; padding-top: 40px;">
        <!-- Кнопка назад -->
        <a href="{{ url('/catalog') }}" style="color: #64748b; text-decoration: none; font-size: 14px; display: inline-block; margin-bottom: 20px;">← Назад в каталог</a>

        <div class="service-detail-card">
            <!-- Фото услуги -->
            <div class="service-detail-image">
                @if($service->image && file_exists(public_path($service->image)))
                    <img src="{{ asset($service->image) }}" alt="{{ $service->name }}">
                @else
                    <div class="service-detail-placeholder">★</div>
                @endif
            </div>

            <!-- Информация -->
            <div class="service-detail-info">
                <span class="service-detail-category">{{ $service->category }}</span>
                <h1>{{ $service->name }}</h1>
                
                @if($service->description)
                    <p class="service-detail-desc">{{ $service->description }}</p>
                @else
                    <p class="service-detail-desc" style="color: #94a3b8; font-style: italic;">Подробное описание скоро появится.</p>
                @endif

                <div class="service-detail-price">{{ number_format($service->price, 0, '', ' ') }} ₽</div>

                @if(Auth::check())
    @if(Auth::user()->role === 'owner')
        <a href="{{ url('/appointments/create') }}" class="btn" style="padding: 14px 30px; font-size: 16px;">Записаться на эту услугу</a>
    @else
        <p style="color: #64748b; font-style: italic; margin-top: 20px;">Запись на приём доступна только владельцам животных.</p>
    @endif
@else
    <a href="{{ url('/login') }}" class="btn" style="padding: 14px 30px; font-size: 16px;">Войти, чтобы записаться</a>
@endif
            </div>
        </div>
    </div>
</body>
</html>