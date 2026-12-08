<header>
    <div class="logo">
        <!-- Правка 1: Логотип ведет на прайс-лист (О нас) -->
        <a href="{{ url('/prices') }}">Ветклиника</a>
    </div>
    <nav>
        <a href="{{ url('/prices') }}">О нас</a>
        <a href="{{ url('/catalog') }}">Каталог</a>
        <a href="{{ url('/reviews') }}">Отзывы</a>
        <a href="{{ url('/contacts') }}">Контакты</a>
        
               @if(Auth::check())
            @if(Auth::user()->role === 'admin')
                <a href="{{ url('/admin/appointments') }}">Панель администратора</a>
            @elseif(Auth::user()->role === 'doctor')
                <a href="{{ url('/doctor/appointments') }}">Панель доктора</a>
            @else
                <a href="{{ url('/appointments') }}">Личный кабинет</a>
            @endif

            <form action="{{ url('/logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit">Выйти</button>
            </form>
        @else
            <a href="{{ url('/login') }}">Войти</a>
        @endif
    </nav>
</header>