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
        <h1>Панель администратора</h1>

        <!-- Вкладки -->
        <div class="admin-tabs">
            <button type="button" class="tab-btn active" onclick="showTab('tab-appointments', this)">Все записи</button>
            <button type="button" class="tab-btn" onclick="showTab('tab-services', this)">Управление услугами</button>
            <button type="button" class="tab-btn" onclick="showTab('tab-doctors', this)">Управление специалистами</button>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <!-- ВКЛАДКА 1: ЗАПИСИ -->
        <div id="tab-appointments" class="tab-section">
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

            @forelse ($appointments as $app)
                <div class="card">
                    <p><strong>Запись № {{ $app->id }}</strong></p>
                    <p><strong>Владелец:</strong> {{ $app->user->fio }} ({{ $app->user->phone }})</p>
                    <p>
    <strong>Питомец:</strong> {{ $app->pet->name }} ({{ $app->pet->species }})
    @php
        // Считаем, сколько раз этот питомец уже был в клинике (завершенные записи)
        $visitCount = \App\Models\Appointment::where('pet_id', $app->pet_id)
                        ->where('status', 'Завершена')
                        ->count();
    @endphp
    @if($visitCount > 0)
        <span style="background: #e0f2fe; color: #0369a1; font-size: 11px; padding: 2px 8px; border-radius: 10px; margin-left: 5px;">
            Постоянный клиент ({{ $visitCount }} визитов)
        </span>
    @endif
</p>
                    <p><strong>Врач:</strong> {{ $app->doctor->fio }}</p>
                    <p><strong>Услуга:</strong> {{ $app->service->name }}</p>
                    
                    <!-- ВЫВОД СУММЫ УСЛУГИ -->
                    <p><strong>Стоимость услуги:</strong> <span style="color: #16a34a; font-weight: bold;">{{ number_format($app->service->price, 2, ',', ' ') }} ₽</span></p>
                    
                    <p><strong>Дата:</strong> {{ $app->date }} в {{ $app->time }}</p>
                    <p><strong>Статус:</strong> {{ $app->status }}</p>

                    @if ($app->review)
                        <p class="review-text"><strong>Отзыв @if($app->rating)({{ $app->rating }}/5)@endif:</strong> {{ $app->review }}</p>
                    @else
                        <p class="no-review"><em>Клиент пока не оставил отзыв.</em></p>
                    @endif

                                        <div class="status-actions">
                        @if(!in_array($app->status, ['Завершена', 'Отменена']))
                            
                            <!-- Кнопка "Подтвердить" доступна, если статус Новая -->
                            <form action="{{ url('/admin/appointments/'.$app->id.'/status') }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Подтверждена">
                                <button type="submit" class="btn btn-confirm" {{ $app->status == 'Подтверждена' ? 'disabled' : '' }}>Подтвердить</button>
                            </form>

                            <!-- Кнопка "Отменить" доступна всегда, пока запись активна -->
                            <form action="{{ url('/admin/appointments/'.$app->id.'/status') }}" method="POST" onsubmit="return confirm('Отменить запись №{{ $app->id }}?');">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Отменена">
                                <button type="submit" class="btn btn-cancel">Отменить</button>
                            </form>

                            <!-- Кнопка "Завершить" ТОЛЬКО если врач уже подтвердил (статус Подтверждена) -->
                            @if($app->status == 'Подтверждена')
                                <form action="{{ url('/admin/appointments/'.$app->id.'/status') }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="Завершена">
                                    <button type="submit" class="btn btn-finish">Завершить</button>
                                </form>
                            @endif

                        @else
                            <!-- Если статус финальный, просто показываем текст -->
                            <p style="color: #64748b; font-style: italic; margin: 0;">Запись завершена, действия недоступны.</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="no-records">Записей пока нет.</p>
            @endforelse
        </div>

        <!-- ВКЛАДКА 2: УСЛУГИ -->
        <div id="tab-services" class="tab-section" style="display: none;">
            <div class="card">
                <p class="card-title"><strong>Добавить новую услугу</strong></p>
                <form action="{{ url('/admin/services') }}" method="POST" class="inline-form" enctype="multipart/form-data">
    @csrf
    <input type="text" name="name" placeholder="Название услуги" required>
    <input type="text" name="category" placeholder="Категория (напр. Стрижка)">
    <input type="number" step="0.01" name="price" placeholder="Цена (руб.)" required>
    <textarea name="description" placeholder="Краткое описание услуги" style="flex: 1; min-width: 200px; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; height: 40px;"></textarea>
    <input type="file" name="image" accept="image/*" style="flex: 1; min-width: 150px;">
    <button type="submit" class="btn">Добавить</button>
</form>
            </div>

            <div class="card table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 50%;">Название</th>
                            <th style="width: 20%;">Цена (руб.)</th>
                            <th style="width: 30%;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($services as $service)
                            <tr>
                                <td>
                                    <form action="{{ url('/admin/services/'.$service->id) }}" method="POST" class="table-form" style="display:block;" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <input type="text" name="name" value="{{ $service->name }}" required>
    <input type="text" name="category" value="{{ $service->category }}" placeholder="Категория" style="margin-top: 5px;">
    <textarea name="description" placeholder="Краткое описание" style="margin-top: 5px; font-size: 12px; width: 100%; padding: 5px; border: 1px solid #cbd5e1; border-radius: 6px; resize: vertical;">{{ $service->description }}</textarea>
</td>
<td>
    <input type="number" step="0.01" name="price" value="{{ $service->price }}" required>
    <input type="file" name="image" accept="image/*" style="margin-top: 5px; font-size: 12px;">
</td>
                                <td class="actions-cell">
                                        <button type="submit" class="btn btn-save">Сохранить</button>
                                    </form>
                                    <form action="{{ url('/admin/services/'.$service->id) }}" method="POST" class="table-form-delete" onsubmit="return confirm('Удалить услугу «{{ $service->name }}»?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ВКЛАДКА 3: ВРАЧИ -->
        <div id="tab-doctors" class="tab-section" style="display: none;">
            <div class="card">
                <p class="card-title"><strong>Добавить нового специалиста</strong></p>
                <form action="{{ url('/admin/doctors') }}" method="POST" class="inline-form" enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="fio" placeholder="ФИО врача" required>
                    <input type="text" name="specialization" placeholder="Специализация" required>
                    <input type="file" name="avatar" accept="image/*">
                    
                    <!-- Чекбоксы для услуг -->
                    <div class="services-checkbox-group">
                        <label class="services-checkbox-label">Какие услуги выполняет врач?</label>
                        <div class="services-checkbox-list">
                            @foreach ($services as $service)
                                <label class="checkbox-item">
                                    <input type="checkbox" name="services[]" value="{{ $service->id }}">
                                    {{ $service->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn">Добавить</button>
                </form>
            </div>

            <div class="card table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 60%;">ФИО и фото</th>
                            <th style="width: 20%;">Специализация</th>
                            <th style="width: 20%;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($doctors as $doctor)
                            <tr>
                                <td>
                                    <form action="{{ url('/admin/doctors/'.$doctor->id) }}" method="POST" class="table-form" enctype="multipart/form-data">
                                        @csrf
                                        @method('PATCH')
                                        <div class="doctor-cell">
                                            @if($doctor->avatar && file_exists(public_path($doctor->avatar)))
                                                <img src="{{ asset($doctor->avatar) }}" class="avatar-mini" alt="">
                                            @else
                                                <div class="avatar-mini avatar-placeholder">👨‍⚕️</div>
                                            @endif
                                            <div class="doctor-fields">
                                                <input type="text" name="fio" value="{{ $doctor->fio }}" required>
                                                <input type="file" name="avatar" accept="image/*" class="file-input">
                                            </div>
                                        </div>
                                        
                                        <!-- Чекбоксы для услуг конкретного врача -->
                                        <div class="services-checkbox-group-table">
                                            <label class="services-checkbox-label-small">Услуги врача:</label>
                                            <div class="services-checkbox-list-small">
                                                @foreach ($services as $service)
                                                    <label class="checkbox-item-small">
                                                        <input type="checkbox" name="services[]" value="{{ $service->id }}"
                                                            {{ $doctor->services->contains($service->id) ? 'checked' : '' }}>
                                                        {{ $service->name }}
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                </td>
                                <td>
                                    <input type="text" name="specialization" value="{{ $doctor->specialization }}" required>
                                </td>
                                <td class="actions-cell">
                                        <button type="submit" class="btn btn-save">Сохранить</button>
                                    </form>
                                    <form action="{{ url('/admin/doctors/'.$doctor->id) }}" method="POST" class="table-form-delete" onsubmit="return confirm('Удалить специалиста «{{ $doctor->fio }}»?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabId, btn) {
            document.querySelectorAll('.tab-section').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            document.getElementById(tabId).style.display = 'block';
            btn.classList.add('active');
            localStorage.setItem('activeAdminTab', tabId);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const savedTab = localStorage.getItem('activeAdminTab');
            if (savedTab && document.getElementById(savedTab)) {
                const btn = document.querySelector(`[onclick*="${savedTab}"]`);
                if (btn) showTab(savedTab, btn);
            }
        });
    </script>
</body>
</html>