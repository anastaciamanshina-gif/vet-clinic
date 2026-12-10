<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Наши услуги и цены</title>
</head>
<body>
    @include('header')

    <div class="container">
        
        <!-- БАННЕР С ТРЕМЯ КАРТИНКАМИ -->
<div class="hero-banner-split">
    <!-- Левая часть: текст -->
    <div class="hero-text">
        <h1>Забота о ваших питомцах</h1>
        <p>Современная ветеринарная клиника с опытными специалистами</p>
<a href="{{ Auth::check() ? url('/appointments/create') : url('/login') }}" class="btn">
    Записаться на прием
</a></div>

    <!-- Правая часть: три картинки -->
    <div class="hero-images">
        <img src="{{ asset('images/banner1.jpg') }}" alt="Питомец 1">
        <img src="{{ asset('images/banner2.jpg') }}" alt="Питомец 2">
        <img src="{{ asset('images/banner3.jpg') }}" alt="Питомец 3">
    </div>
</div>
<!-- КОНЕЦ БАННЕРА -->


            <!-- Блок с призывом в каталог -->
        <div class="card" style="padding: 40px; margin-bottom: 40px; border-left: none; text-align: left;">
            <h2 style="margin-bottom: 15px;">Наши услуги и цены</h2>
            <p style="color: #64748b; margin-bottom: 25px; font-size: 16px;">Полный список процедур с ценами и фотографиями вы найдете в нашем каталоге.</p>
            <a href="{{ url('/catalog') }}" class="btn" style="font-size: 18px; padding: 14px 40px;">Перейти в каталог услуг</a>
        </div>

        <!-- <div style="margin-top: 30px;">
            <a href="{{ url('/regist') }}" class="btn">Записаться на прием</a>
        </div> -->

        <br>

        <h2>Наши специалисты</h2>
        <div class="doctors-grid">
            @foreach ($doctors as $doctor)
                <div class="card doctor-card">
                    @if($doctor->avatar)
                        <!-- ВАЖНО: Добавлен asset(), так как теперь путь к файлу -->
                        <img src="{{ asset($doctor->avatar) }}" class="avatar-round" alt="{{ $doctor->fio }}">
                    @else
                        <div class="avatar-round avatar-placeholder">👨‍⚕️</div>
                    @endif
                    <h3 style="margin-top: 10px;">{{ $doctor->fio }}</h3>
                    <p style="margin: 5px 0;"><strong>Специализация:</strong> {{ $doctor->specialization }}</p>
                </div>
            @endforeach
        </div>

        <br>
        <!-- <a href="{{ url('/appointments') }}" class="btn">Перейти в личный кабинет</a> -->
    </div>
</body>
</html>