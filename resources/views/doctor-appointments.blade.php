<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Расписание врача</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container">
        <h1>Мое расписание</h1>

        <!-- АВАТАР ВРАЧА (как у владельца) -->
        <div class="profile-header">
    @if(Auth::user()->avatar && file_exists(public_path(Auth::user()->avatar)))
        <img src="{{ asset(Auth::user()->avatar) }}" class="avatar-round" alt="Аватар">
    @else
        <div class="avatar-round avatar-placeholder">👨‍⚕️</div>
    @endif
    <p class="doctor-greeting">Добро пожаловать, <strong>{{ Auth::user()->fio }}</strong>!</p>
</div>

        <div class="logout-wrapper">
            <form action="{{ url('/logout') }}" method="POST">
                @csrf
            </form>
        </div>

        <div class="doctor-filter">
            <form action="{{ url('/doctor/appointments') }}" method="GET">
                <label>Показать записи на дату:</label>
                <input type="date" name="date" value="{{ request('date') }}">
                <button type="submit" class="btn">Показать</button>
                <a href="{{ url('/doctor/appointments') }}" class="link-reset">Сбросить</a>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Дата</th>
                    <th>Время</th>
                    <th>Питомец</th>
                    <th>Владелец</th>
                    <th>Услуга</th>
                    <th>Статус</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($appointments as $app)
                    <tr>
                        <td>{{ $app->date }}</td>
                        <td>{{ $app->time }}</td>
                        <td>
                            {{ $app->pet->name }}
                            <a href="{{ url('/doctor/pets/'.$app->pet->id.'/card') }}" class="link-small">(Карточка)</a>
                        </td>
                        <td>{{ $app->user->fio }}</td>
                        <td>{{ $app->service->name }}</td>
                        <td>
    <span class="status-badge status-{{ mb_strtolower($app->status) }}">
        {{ $app->status }}
    </span>
</td>
                        <td>
                            <form action="{{ url('/doctor/appointments/'.$app->id.'/status') }}" method="POST" class="status-form">
                                @csrf
                                @method('PATCH')
                                <select name="status" required>
                                    <option value="Новая" {{ $app->status == 'Новая' ? 'selected' : '' }}>Новая</option>
                                    <option value="Подтверждена" {{ $app->status == 'Подтверждена' ? 'selected' : '' }}>Подтверждена</option>
                                    <option value="Завершена" {{ $app->status == 'Завершена' ? 'selected' : '' }}>Завершена</option>
                                    <option value="Отменена" {{ $app->status == 'Отменена' ? 'selected' : '' }}>Отменена</option>
                                </select>
                                <button type="submit" class="btn">ОК</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">У вас пока нет записей.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>