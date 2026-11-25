<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Авторизация</title>
</head>
<body>
    @include('header')
        <div class="container">
        <h1>Авторизация</h1>
        @if ($errors->any())
            <div class="alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="form-card"> <!-- ВОТ ЭТА ОБЕРТКА -->
            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <label>Логин</label>
                <input type="text" name="login" placeholder="Введите логин" required>

                <label>Пароль</label>
                <input type="password" name="password" placeholder="Введите пароль" required>

                <button type="submit" class="btn btn-block">Войти</button>
            </form>
            
            <div class="form-links">
                <a href="{{ url('/regist') }}">Еще не зарегистрированы? Регистрация</a>
            </div>
        </div>
    </div>
</body>
</html>