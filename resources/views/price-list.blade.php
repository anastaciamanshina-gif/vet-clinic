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
        <a href="{{ url('/regist') }}" class="btn">Записаться на прием</a>
    </div>

    <!-- Правая часть: три картинки -->
    <div class="hero-images">
        <img src="{{ asset('images/banner1.jpg') }}" alt="Питомец 1">
        <img src="{{ asset('images/banner2.jpg') }}" alt="Питомец 2">
        <img src="{{ asset('images/banner3.jpg') }}" alt="Питомец 3">
    </div>
</div>
<!-- КОНЕЦ БАННЕРА -->

        <h1 style="margin-top: 40px;">Наши услуги и цены</h1>

        <table>
            <thead>
                <tr>
                    <th style="width: 10%;">Иконка</th>
                    <th>Услуга</th>
                    <th style="width: 25%;">Цена (руб.)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($services as $service)
                    <tr>
                        <td class="service-icon">
                            @switch($service->name)
                                @case('Первичный приём') 🩺 @break
                                @case('Вакцинация')      💉 @break
                                @case('Анализы')         🔬 @break
                                @case('Узи')             🖥️ @break
                                @default                 🐾
                            @endswitch
                        </td>
                        <td>{{ $service->name }}</td>
                        <td>{{ number_format($service->price, 2, ',', ' ') }} ₽</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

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