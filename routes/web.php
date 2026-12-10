<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;

/*
|--------------------------------------------------------------------------
| Публичные маршруты (доступны всем)
|--------------------------------------------------------------------------
*/

// Главная страница (редирект на регистрацию)
Route::get('/', function () {
    return redirect('/regist');
});

// Авторизация
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'AuthLogin']);

// Регистрация
Route::get('/regist', [AuthController::class, 'registr']);
Route::post('/regist', [AuthController::class, 'Regist'])->name('Regist');

// Выход
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/prices', [AppointmentController::class, 'priceList']);

Route::get('/reviews', [AppointmentController::class, 'reviews']);
/*
|--------------------------------------------------------------------------
| Маршруты для авторизованных пользователей (владельцы и врачи)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // --- Зона владельца (запись на прием, питомцы, отзывы) ---
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::get('/appointments/create', [AppointmentController::class, 'create']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::post('/appointments/{id}/review', [AppointmentController::class, 'addReview']);
    
    Route::get('/pets/create', [PetController::class, 'create']);
    Route::post('/pets', [PetController::class, 'store']);

    // --- Зона врача (расписание и смена статуса) ---
    Route::get('/doctor/appointments', [DoctorController::class, 'index']);
    Route::patch('/doctor/appointments/{id}/status', [DoctorController::class, 'updateStatus']);

    Route::get('/doctor/appointments/{id}/pet-card', [DoctorController::class, 'editPet'])->name('doctor.pet-card');
Route::put('/doctor/appointments/{id}/pet-card', [DoctorController::class, 'updatePet'])->name('doctor.pet-card.update');

        Route::patch('/appointments/{id}/cancel', [AppointmentController::class, 'cancel']);
});


/*
|--------------------------------------------------------------------------
| Маршруты для администратора (только для админа)
|--------------------------------------------------------------------------
*/

Route::middleware('admin')->group(function () {
    Route::get('/admin/appointments', [AdminController::class, 'index']);
    Route::patch('/admin/appointments/{id}/status', [AdminController::class, 'updateStatus']);

    // Управление услугами
    Route::post('/admin/services', [AdminController::class, 'storeService']);
    Route::patch('/admin/services/{id}', [AdminController::class, 'updateService']);
    Route::delete('/admin/services/{id}', [AdminController::class, 'destroyService']);

    // Управление врачами
    Route::post('/admin/doctors', [AdminController::class, 'storeDoctor']);
    Route::patch('/admin/doctors/{id}', [AdminController::class, 'updateDoctor']);
    Route::delete('/admin/doctors/{id}', [AdminController::class, 'destroyDoctor']);
});

Route::get('/contacts', function () {
    return view('contacts');
})->name('contacts');

Route::get('/catalog', [AppointmentController::class, 'catalog'])->name('catalog');
Route::get('/catalog/{id}', [AppointmentController::class, 'showService'])->name('catalog.show');