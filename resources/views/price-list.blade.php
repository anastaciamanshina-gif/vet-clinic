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
        <h1>Наши услуги и цены</h1>

        <!-- Таблица (класс table добавится автоматически) -->
        <table>
            <thead>
                <tr>
                    <th>Услуга</th>
                    <th>Цена (руб.)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($services as $service)
                    <tr>
                        <td>{{ $service->name }}</td>
                        <td>{{ number_format($service->price, 2, ',', ' ') }} ₽</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        <div style="margin-top: 30px;">
            <a href="{{ url('/regist') }}" class="btn">Записаться на прием</a>
        </div>

        <br>

        <h2>Наши специалисты</h2>
        <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 15px;">
            @foreach ($doctors as $doctor)
                <div class="card" style="flex: 1; min-width: 250px;">
                    <h3 style="margin-top: 0;">{{ $doctor->fio }}</h3>
                    <p style="margin: 5px 0;"><strong>Специализация:</strong> {{ $doctor->specialization }}</p>
                </div>
            @endforeach
        </div>
        
        <br>
        <a href="{{ url('/appointments') }}" class="btn">Перейти в личный кабинет</a>
    </div>
</body>
</html>