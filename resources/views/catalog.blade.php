<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог услуг</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container">
        <h1 style="margin-bottom: 30px;">Каталог услуг</h1>

        <!-- Фильтры по категориям -->
        <div class="catalog-filters">
            <a href="{{ url('/catalog') }}" class="filter-btn {{ !request('category') ? 'active' : '' }}">Все</a>
            @foreach($categories as $cat)
                <a href="{{ url('/catalog?category='.$cat) }}" class="filter-btn {{ request('category') == $cat ? 'active' : '' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <!-- Сетка услуг -->
        <div class="catalog-grid">
            @forelse($services as $service)
                <!-- Вся карточка теперь является ссылкой на страницу услуги -->
                <a href="{{ url('/catalog/'.$service->id) }}" class="catalog-card" style="text-decoration: none; color: inherit; display: flex; flex-direction: column;">
                    <div class="catalog-image">
                        @if($service->image && file_exists(public_path($service->image)))
                            <img src="{{ asset($service->image) }}" alt="{{ $service->name }}">
                        @else
                            <span>★</span>
                        @endif
                    </div>
                    <div class="catalog-info">
                        <h3>{{ $service->name }}</h3>
                        <p class="catalog-price">{{ number_format($service->price, 0, '', ' ') }} ₽</p>
                        <p class="catalog-category">{{ $service->category }}</p>
                    </div>
                </a>
            @empty
                <p>В этой категории пока нет услуг.</p>
            @endforelse
        </div>
    </div>
</body>
</html>