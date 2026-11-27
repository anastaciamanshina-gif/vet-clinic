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
            <div class="card review-card">
                <!-- Аватарка клиента -->
                <div class="review-avatar">
                    @if($review->user->avatar && file_exists(public_path($review->user->avatar)))
                        <img src="{{ asset($review->user->avatar) }}" alt="Аватар">
                    @else
                        <div class="avatar-placeholder-text">
                            {{ mb_substr($review->user->fio, 0, 1) }}
                        </div>
                    @endif
                </div>

                <!-- Контент отзыва -->
                <div class="review-content">
                    <div class="review-header">
                        <span class="review-author">{{ $review->user->fio }}</span>
                        <span class="review-date">{{ $review->updated_at->format('d.m.Y') }}</span>
                    </div>
                    
                    <div class="review-pet-info">
                        Питомец: <strong>{{ $review->pet->name }}</strong> ({{ $review->pet->species }})
                    </div>

                    <!-- Звёзды -->
                    <div class="review-rating">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= $review->rating)
                                <span class="star filled">★</span>
                            @else
                                <span class="star">★</span>
                            @endif
                        @endfor
                        <span class="rating-number">({{ $review->rating }}/5)</span>
                    </div>

                    <p class="review-text">{{ $review->review }}</p>

                    <div class="review-footer">
                        <span><strong>Врач:</strong> {{ $review->doctor->fio }}</span>
                        <span><strong>Услуга:</strong> {{ $review->service->name }}</span>
                    </div>
                </div>
            </div>
        @empty
            <p style="text-align: center; color: #666;">Пока нет отзывов. Станьте первым!</p>
        @endforelse
    </div>
</body>
</html>