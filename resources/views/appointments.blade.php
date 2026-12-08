<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Личный кабинет</title>
</head>
<body>
    @include('header')

    <div class="container">
        <h1>Личный кабинет</h1>

        <div class="dashboard-header">
            @if(Auth::user()->avatar)
                <img src="{{ asset(Auth::user()->avatar) }}" alt="Аватар" class="avatar">
            @endif
            <p>Добро пожаловать, <strong>{{ Auth::user()->fio }}</strong>!</p>
        </div>
        
        <div class="action-buttons">
            <a href="{{ url('/appointments/create') }}" class="btn">+ Записаться на прием</a>
            <a href="{{ url('/catalog') }}" class="btn">Посмотреть каталог услуг</a>
        </div>

                <div class="filter-bar" style="margin-top: 30px; margin-bottom: 20px;">
            <form action="{{ url('/appointments') }}" method="GET" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <label style="font-weight: bold; margin: 0;">Фильтр по статусу:</label>
                <select name="status" onchange="this.form.submit()" style="padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px;">
                    <option value="">Все записи</option>
                    <option value="Новая" {{ request('status') == 'Новая' ? 'selected' : '' }}>Новые</option>
                    <option value="Подтверждена" {{ request('status') == 'Подтверждена' ? 'selected' : '' }}>Подтвержденные</option>
                    <option value="Завершена" {{ request('status') == 'Завершена' ? 'selected' : '' }}>Завершенные</option>
                    <option value="Отменена" {{ request('status') == 'Отменена' ? 'selected' : '' }}>Отмененные</option>
                </select>
                <a href="{{ url('/appointments') }}" class="link-reset" style="color: #007bff; text-decoration: none; font-size: 14px;">Сбросить</a>
            </form>
        </div>

        <h2>Ваши записи</h2>
        
        @forelse ($appointments as $app)
           <div class="card">
    <p><strong>Дата:</strong> {{ $app->date }} в {{ $app->time }}</p>
    <p><strong>Врач:</strong> {{ $app->doctor->fio }}</p>
    <p><strong>Услуга:</strong> {{ $app->service->name }}</p>
    <p><strong>Питомец:</strong> {{ $app->pet->name }}</p>
    
    <!-- Красивый бейдж статуса -->
    <p>
        <strong>Статус:</strong> 
        <span class="status-badge status-{{ mb_strtolower($app->status) }}">
            {{ $app->status }}
        </span>
    </p>

    <!-- Кнопка отмены -->
    @if (in_array($app->status, ['Новая', 'Подтверждена']))
        <form action="{{ url('/appointments/'.$app->id.'/cancel') }}" method="POST" class="cancel-form">
            @csrf
            @method('PATCH')
            <button type="submit">Отменить запись</button>
        </form>
    @endif

    <!-- Форма отзыва -->
    @if ($app->status == 'Завершена')
        <div class="review-block">
            <h4>Оставить отзыв</h4>
            
            @if ($app->review)
                <p class="review-text"><strong>Ваш отзыв ({{ $app->rating }}/5):</strong> {{ $app->review }}</p>
            @endif

            <form action="{{ url('/appointments/'.$app->id.'/review') }}" method="POST" class="review-form">
                @csrf
                
                <label>Оценка:</label>
                <select name="rating" required>
                    <option value="">Выберите оценку</option>
                    <option value="5">5 — Отлично</option>
                    <option value="4">4 — Хорошо</option>
                    <option value="3">3 — Нормально</option>
                    <option value="2">2 — Плохо</option>
                    <option value="1">1 — Ужасно</option>
                </select>

                <label>Текст отзыва:</label>
                <textarea name="review" rows="3" placeholder="Напишите ваш отзыв..." required></textarea>
                
                <button type="submit" class="btn">Отправить отзыв</button>
            </form>
        </div>
    @endif
</div>
        @empty
            <p>У вас пока нет записей.</p>
        @endforelse
    </div>
</body>
</html>