<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Контакты</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container">
        <h1 style="text-align: center; margin-bottom: 40px;">Контакты</h1>

        <div class="contact-page-grid">
            <!-- Блок с адресом -->
            <div class="contact-card">
                <div class="contact-card-icon">📍</div>
                <h3>Наш адрес</h3>
                <p>г. Москва, ул. Зоологическая, д. 15</p>
                <p style="font-size: 14px; color: #888; margin-top: 10px;">Вход со стороны двора, 1 этаж</p>
            </div>

            <!-- Блок с телефоном -->
            <div class="contact-card">
                <div class="contact-card-icon">📞</div>
                <h3>Телефон</h3>
                <p><a href="tel:+74951234567">+7 (495) 123-45-67</a></p>
                <p style="font-size: 14px; color: #888; margin-top: 10px;">Звонки принимаются круглосуточно</p>
            </div>

            <!-- Блок с режимом работы -->
            <div class="contact-card">
                <div class="contact-card-icon">🕒</div>
                <h3>Режим работы</h3>
                <p>Пн-Вс: с 09:00 до 21:00</p>
                <p style="font-size: 14px; color: #888; margin-top: 10px;">Прием врачей по предварительной записи</p>
            </div>
        </div>

        <!-- Блок "Как добраться" (текстом) -->
        <div class="how-to-get">
            <h2>Как добраться</h2>
            <p>Мы находимся в 5 минутах пешком от станции метро «Зоологическая». Выйдите из метро, поверните налево и идите прямо до перекрестка. Наш вход — со стороны двора, вы увидите вывеску «Ветеринарная клиника».</p>
            <p>Рядом с клиникой есть бесплатная парковка для клиентов.</p>
        </div>
    </div>
</body>
</html>