<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Карточка животного</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container">
        <h1>Карточка животного: {{ $pet->name }}</h1>
        
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <!-- Используем твой класс pet-info -->
        <div class="pet-info">
            <p><strong>Вид:</strong> {{ $pet->species }}</p>
            <p><strong>Порода:</strong> {{ $pet->breed }}</p>
            <p><strong>Возраст:</strong> {{ $pet->age }}</p>
            <p><strong>Владелец:</strong> {{ $pet->user->fio }}</p>
        </div>

        <!-- Используем твой класс form-container -->
        <div class="form-container">
            <form action="{{ url('/doctor/pets/'.$pet->id.'/card') }}" method="POST">
                @csrf
                @method('PUT')

                <label>Анамнез:</label>
                <textarea name="anamnesis" rows="3">{{ $pet->anamnesis }}</textarea>

                <label>Диагноз:</label>
                <textarea name="diagnosis" rows="3">{{ $pet->diagnosis }}</textarea>

                <label>Назначения:</label>
                <textarea name="prescriptions" rows="3">{{ $pet->prescriptions }}</textarea>

                <button type="submit" class="btn btn-block">Сохранить</button>
            </form>
        </div>
        
        <div class="back-link-container">
            <a href="{{ url('/doctor/appointments') }}" class="btn-link">Вернуться к расписанию</a>
        </div>
    </div>
</body>
</html>