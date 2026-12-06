<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Карточка животного</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container">
                <h1 style="margin-bottom: 30px;">Карточка животного: <span style="color: #007bff;">{{ $appointment->pet->name }}</span></h1>
        
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <!-- Блок с информацией о питомце (твои классы) -->
        <div class="pet-info-card">
            <div class="pet-info-item">
                <span class="pet-label">Вид</span>
                <span class="pet-value">{{ $appointment->pet->species }}</span>
            </div>
            <div class="pet-info-item">
                <span class="pet-label">Порода</span>
                <span class="pet-value">{{ $appointment->pet->breed }}</span>
            </div>
            <div class="pet-info-item">
                <span class="pet-label">Возраст</span>
                <span class="pet-value">{{ $appointment->pet->age }} лет</span>
            </div>
            <div class="pet-info-item">
                <span class="pet-label">Владелец</span>
                <span class="pet-value">{{ $appointment->user->fio }}</span>
            </div>
        </div>

        <!-- Форма медицинских записей (твои классы) -->
        <div class="medical-form-card">
            <h3 style="margin-top: 0; margin-bottom: 20px;">Медицинские записи (приём от {{ $appointment->date }})</h3>
            <form action="{{ url('/doctor/appointments/'.$appointment->id.'/pet-card') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Анамнез:</label>
                    <textarea name="anamnesis" rows="3" placeholder="История болезни...">{{ $appointment->anamnesis }}</textarea>
                </div>

                <div class="form-group">
                    <label>Диагноз:</label>
                    <textarea name="diagnosis" rows="3" placeholder="Поставленный диагноз...">{{ $appointment->diagnosis }}</textarea>
                </div>

                <div class="form-group">
                    <label>Назначения:</label>
                    <textarea name="prescriptions" rows="3" placeholder="Лечение и рекомендации...">{{ $appointment->prescriptions }}</textarea>
                </div>

                <button type="submit" class="btn btn-block">Сохранить изменения</button>
            </form>
        </div>
        
        <!-- История посещений -->
        <div class="medical-form-card" style="margin-top: 30px;">
            <h3 style="margin-top: 0; margin-bottom: 20px;">История посещений</h3>
            
            @if($history->isEmpty())
                <p style="color: #64748b; font-style: italic;">У этого питомца еще не было завершенных приемов.</p>
            @else
                <div class="history-timeline">
                    @foreach($history as $visit)
                        <div class="history-item">
                            <div class="history-date">
                                <span class="history-day">{{ \Carbon\Carbon::parse($visit->date)->format('d') }}</span>
                                <span class="history-month">{{ \Carbon\Carbon::parse($visit->date)->translatedFormat('M') }}</span>
                                <span class="history-year">{{ \Carbon\Carbon::parse($visit->date)->format('Y') }}</span>
                            </div>
                            <div class="history-content">
                                <div class="history-header">
                                    <strong>{{ $visit->service->name }}</strong>
                                    <span class="history-doctor">Врач: {{ $visit->doctor->fio }}</span>
                                </div>
                                
                                <!-- ВЫВОДИМ ДАННЫЕ ВРАЧА ИЗ ИСТОРИИ -->
                                @if($visit->anamnesis || $visit->diagnosis || $visit->prescriptions)
                                    <div class="history-medical-data">
                                        @if($visit->anamnesis) <p><strong>Анамнез:</strong> {{ $visit->anamnesis }}</p> @endif
                                        @if($visit->diagnosis) <p><strong>Диагноз:</strong> {{ $visit->diagnosis }}</p> @endif
                                        @if($visit->prescriptions) <p><strong>Назначения:</strong> {{ $visit->prescriptions }}</p> @endif
                                    </div>
                                @endif

                                @if($visit->review)
                                    <p class="history-review"><em>Отзыв клиента: "{{ $visit->review }}" ({{ $visit->rating }}/5)</em></p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="back-link-container">
            <a href="{{ url('/doctor/appointments') }}" class="btn-link">← Вернуться к расписанию</a>
        </div>
    </div>
</body>
</html>