<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создать запись</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container">
        <h1>Создание записи на прием</h1>

        @if ($errors->any())
            <div class="alert-danger" style="max-width: 600px; margin: 0 auto 20px auto;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="app-form-box">
            <form action="{{ url('/appointments') }}" method="POST">
                @csrf
                
                <label>Питомец:</label>
                <select name="pet_id" required>
                    <option value="">Выберите питомца</option>
                    @foreach ($pets as $pet)
                        <option value="{{ $pet->id }}">{{ $pet->name }} ({{ $pet->species }})</option>
                    @endforeach
                </select>
                <a href="{{ url('/pets/create') }}" class="link-small">+ Добавить питомца</a>

                <label>Врач:</label>
                <select name="doctor_id" id="doctor-select" required>
                    <option value="">Выберите врача</option>
                    @foreach ($doctors as $doctor)
                        <!-- Мы сохраняем ID услуг врача в атрибут data-services -->
                        <option value="{{ $doctor->id }}" data-services="{{ $doctor->services->pluck('id')->implode(',') }}">
                            {{ $doctor->fio }} ({{ $doctor->specialization }})
                        </option>
                    @endforeach
                </select>

                 <label>Услуга:</label>
                <select name="service_id" id="service-select" required>
                    <option value="">Выберите услугу</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" data-service-id="{{ $service->id }}">
                            {{ $service->name }} — {{ $service->price }} руб.
                        </option>
                    @endforeach
                </select>

                <label>Дата:</label>
                <input type="date" name="date" required>

                <label>Время:</label>
                <input type="time" name="time" required>

                <button type="submit" class="btn btn-block">Записаться</button>
            </form>
        </div>
        
        <div class="back-link-container">
            <a href="{{ url('/appointments') }}" class="btn-link">Вернуться в личный кабинет</a>
        </div>
    </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const doctorSelect = document.getElementById('doctor-select');
            const serviceSelect = document.getElementById('service-select');
            const allServices = Array.from(serviceSelect.options).filter(opt => opt.value !== "");

            doctorSelect.addEventListener('change', function() {
                const selectedOption = doctorSelect.options[doctorSelect.selectedIndex];
                const servicesString = selectedOption.getAttribute('data-services');
                
                serviceSelect.innerHTML = '<option value="">Выберите услугу</option>';

                if (servicesString) {
                    const allowedIds = servicesString.split(',');
                    
                    allServices.forEach(option => {
                        if (allowedIds.includes(option.value)) {
                            serviceSelect.appendChild(option);
                        }
                    });
                } else {
                    allServices.forEach(option => serviceSelect.appendChild(option));
                }
            });
        });
    </script>
</body>
</html>