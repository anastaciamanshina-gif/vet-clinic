<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Регистрация</title>
</head>
<body>
    @include('header')
    <div class="container">
        <h1>Регистрация</h1>
        
        @if ($errors->any())
            <div class="alert-danger" style="max-width: 500px; margin: 0 auto 20px auto;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">
            <form action="{{ url('/regist') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label>Логин</label>
                <input type="text" name="login" placeholder="Введите логин" required value="{{ old('login') }}">

                <label>Пароль</label>
                <input type="password" name="password" placeholder="Введите пароль" required>

                <label>ФИО</label>
                <input type="text" name="fio" placeholder="Введите ваше ФИО" required value="{{ old('fio') }}">

                <label>Телефон</label>
                <input type="tel" name="phone" id="phone" placeholder="8(999)999-99-99" maxlength="16" required value="{{ old('phone') }}">

                <label>Email</label>
                <input type="email" name="email" placeholder="Введите Email" required value="{{ old('email') }}">

                <label>Аватарка (необязательно)</label>
                <input type="file" name="avatar">

                <button type="submit" class="btn btn-block">Создать аккаунт</button>
            </form>

            <div class="form-links">
                <a href="{{ url('/login') }}">Уже зарегистрированы? Войти</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInput = document.getElementById('phone');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.startsWith('7')) value = '8' + value.slice(1);
                    if (!value.startsWith('8') && value.length > 0) value = '8' + value;
                    if (value.length > 1) {
                        value = value.slice(0, 11);
                        value = value.replace(/(\d)(\d{3})(\d{3})(\d{2})(\d{2})/, '$1($2)$3-$4-$5');
                    }
                    e.target.value = value;
                });
            }
        });
    </script>
</body>
</html>