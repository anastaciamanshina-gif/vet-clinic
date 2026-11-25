<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Отзывы клиентов</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container">
        <h1>Отзывы наших клиентов</h1>

        @forelse ($reviews as $review)
            <div class="card">
                <p><strong>Клиент:</strong> {{ $review->user->fio }}</p>
                <p><strong>Питомец:</strong> {{ $review->pet->name }} ({{ $review->pet->species }})</p>
                <p><strong>Врач:</strong> {{ $review->doctor->fio }}</p>
                <p><strong>Услуга:</strong> {{ $review->service->name }}</p>
                
                <!-- ВЫВОД ЗВЁЗД -->
                <p><strong>Оценка:</strong> 
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $review->rating)
                            <span style="color: gold;">★</span>
                        @else
                            <span style="color: #ccc;">★</span>
                        @endif
                    @endfor
                    ({{ $review->rating }}/5)
                </p>

                <p><strong>Отзыв:</strong> {{ $review->review }}</p>
                <p style="color: #6c757d; font-size: 14px;">Оставлен: {{ $review->updated_at->format('d.m.Y') }}</p>
            </div>
        @empty
            <p>Пока нет отзывов. Станьте первым!</p>
        @endforelse
    </div>
</body>
</html>