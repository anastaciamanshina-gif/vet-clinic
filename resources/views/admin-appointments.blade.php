<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container">
        <h1>Панель администратора: Все записи</h1>

        <!-- Фильтр -->
        <div class="filter-bar">
            <form action="{{ url('/admin/appointments') }}" method="GET">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Все статусы</option>
                    <option value="Новая" {{ request('status') == 'Новая' ? 'selected' : '' }}>Новые</option>
                    <option value="Подтверждена" {{ request('status') == 'Подтверждена' ? 'selected' : '' }}>Подтвержденные</option>
                    <option value="Завершена" {{ request('status') == 'Завершена' ? 'selected' : '' }}>Завершенные</option>
                    <option value="Отменена" {{ request('status') == 'Отменена' ? 'selected' : '' }}>Отмененные</option>
                </select>
                <input type="date" name="date" value="{{ request('date') }}">
                <button type="submit" class="btn">Показать</button>
                <a href="{{ url('/admin/appointments') }}" class="link-reset">Сбросить</a>
            </form>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <!-- Список записей -->
        @forelse ($appointments as $app)
            <div class="card">
                <p><strong>Запись № {{ $app->id }}</strong></p>
                <p><strong>Владелец:</strong> {{ $app->user->fio }} ({{ $app->user->phone }})</p>
                <p><strong>Питомец:</strong> {{ $app->pet->name }} ({{ $app->pet->species }})</p>
                <p><strong>Врач:</strong> {{ $app->doctor->fio }}</p>
                <p><strong>Услуга:</strong> {{ $app->service->name }}</p>
                <p><strong>Дата:</strong> {{ $app->date }} в {{ $app->time }}</p>
                <p><strong>Статус:</strong> {{ $app->status }}</p>

                @if ($app->review)
                    <p class="review-text"><strong>Отзыв @if($app->rating)({{ $app->rating }}/5)@endif:</strong> {{ $app->review }}</p>
                @else
                    <p class="no-review"><em>Клиент пока не оставил отзыв.</em></p>
                @endif

                <div class="status-form">
                    <form action="{{ url('/admin/appointments/'.$app->id.'/status') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <select name="status" required>
                            <option value="Новая" {{ $app->status == 'Новая' ? 'selected' : '' }}>Новая</option>
                            <option value="Подтверждена" {{ $app->status == 'Подтверждена' ? 'selected' : '' }}>Подтверждена</option>
                            <option value="Завершена" {{ $app->status == 'Завершена' ? 'selected' : '' }}>Завершена</option>
                            <option value="Отменена" {{ $app->status == 'Отменена' ? 'selected' : '' }}>Отменена</option>
                        </select>
                        <button type="submit" class="btn">Сохранить</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="no-records">Записей пока нет.</p>
        @endforelse
    </div>
</body>
</html>