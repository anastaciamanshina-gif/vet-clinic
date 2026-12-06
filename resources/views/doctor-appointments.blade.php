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
                            <a href="{{ url('/doctor/appointments/'.$app->id.'/pet-card') }}" class="link-small">(Карточка)</a>
                        </td>
                        <td>{{ $app->user->fio }}</td>
                        <td>{{ $app->service->name }}</td>
                        <td>
    <span class="status-badge status-{{ mb_strtolower($app->status) }}">
        {{ $app->status }}
    </span>
</td>
                                                <td class="actions-cell">
                            <!-- Если запись Новая, врач может Подтвердить или Отменить -->
                            @if($app->status == 'Новая')
                                <form action="{{ url('/doctor/appointments/'.$app->id.'/status') }}" method="POST" style="display:inline;">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Подтверждена">
                                    <button type="submit" class="btn btn-confirm">Подтвердить</button>
                                </form>
                                <form action="{{ url('/doctor/appointments/'.$app->id.'/status') }}" method="POST" style="display:inline;" onsubmit="return confirm('Отменить запись?');">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Отменена">
                                    <button type="submit" class="btn btn-cancel">Отменить</button>
                                </form>
                            @endif

                            <!-- Если запись Подтверждена, врач может Завершить или Отменить -->
                            @if($app->status == 'Подтверждена')
                                <form action="{{ url('/doctor/appointments/'.$app->id.'/status') }}" method="POST" style="display:inline;">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Завершена">
                                    <button type="submit" class="btn btn-finish">Завершить</button>
                                </form>
                                <form action="{{ url('/doctor/appointments/'.$app->id.'/status') }}" method="POST" style="display:inline;" onsubmit="return confirm('Отменить запись?');">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Отменена">
                                    <button type="submit" class="btn btn-cancel">Отменить</button>
                                </form>
                            @endif

                            <!-- Если запись уже завершена или отменена, кнопок нет -->
                            @if(in_array($app->status, ['Завершена', 'Отменена']))
                                <span style="color: #94a3b8; font-size: 14px;">Действий нет</span>
                            @endif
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