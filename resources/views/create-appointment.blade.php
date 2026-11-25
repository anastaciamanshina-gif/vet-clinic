<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создать запись</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container">
        <h1>Создание записи на прием</h1>

        @if ($errors->any())
            <div class="alert-danger" style="max-width: 600px; margin: 0 auto 20px auto;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="app-form-box">
            <form action="{{ url('/appointments') }}" method="POST">
                @csrf
                
                <label>Питомец:</label>
                <select name="pet_id" required>
                    <option value="">Выберите питомца</option>
                    @foreach ($pets as $pet)
                        <option value="{{ $pet->id }}">{{ $pet->name }} ({{ $pet->species }})</option>
                    @endforeach
                </select>
                <a href="{{ url('/pets/create') }}" class="link-small">+ Добавить питомца</a>

                <label>Врач:</label>
                <select name="doctor_id" required>
                    <option value="">Выберите врача</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->fio }} ({{ $doctor->specialization }})</option>
                    @endforeach
                </select>

                <label>Услуга:</label>
                <select name="service_id" required>
                    <option value="">Выберите услугу</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}">{{ $service->name }} — {{ $service->price }} руб.</option>
                    @endforeach
                </select>

                <label>Дата:</label>
                <input type="date" name="date" required>

                <label>Время:</label>
                <input type="time" name="time" required>

                <button type="submit" class="btn btn-block">Записаться</button>
            </form>
        </div>
        
        <div class="back-link-container">
            <a href="{{ url('/appointments') }}" class="btn-link">Вернуться в личный кабинет</a>
        </div>
    </div>
</body>
</html>