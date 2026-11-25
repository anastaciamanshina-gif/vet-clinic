<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить питомца</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container">
        <h1>Добавление питомца</h1>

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
            <form action="{{ url('/pets') }}" method="POST">
                @csrf
                
                <label>Кличка:</label>
                <input type="text" name="name" required placeholder="Например, Барсик">

                <label>Вид:</label>
                <select name="species" required>
                    <option value="">Выберите вид</option>
                    <option value="Кошка">Кошка</option>
                    <option value="Собака">Собака</option>
                    <option value="Попугай">Попугай</option>
                    <option value="Грызун">Грызун</option>
                    <option value="Другое">Другое</option>
                </select>

                <label>Порода (необязательно):</label>
                <input type="text" name="breed" placeholder="Например, Британская">

                <label>Возраст (лет, необязательно):</label>
                <input type="number" name="age" min="0" placeholder="Например, 3">

                <button type="submit" class="btn btn-block">Сохранить питомца</button>
            </form>
        </div>
        
        <div class="back-link-container">
            <a href="{{ url('/appointments/create') }}" class="btn-link">Вернуться к записи на прием</a>
        </div>
    </div>
</body>
</html>