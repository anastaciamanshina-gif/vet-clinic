<header>
    <div class="logo">
        <a href="{{ url('/') }}">Ветклиника</a>
    </div>
    <nav>
        <a href="{{ url('/prices') }}">Прайс-лист</a>
        <a href="{{ url('/reviews') }}">Отзывы</a>
        @if(Auth::check())
            <a href="{{ url('/appointments') }}">Личный кабинет</a>
            <form action="{{ url('/logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit">Выйти</button>
            </form>
        @else
            <a href="{{ url('/login') }}">Войти</a>
            <a href="{{ url('/regist') }}">Регистрация</a>
        @endif
    </nav>
</header>