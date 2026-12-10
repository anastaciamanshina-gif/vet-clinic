<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    // Показать список записей текущего пользователя (Личный кабинет)
        public function index(Request $request)
    {
        $query = Appointment::with(['pet', 'doctor', 'service'])
                    ->where('user_id', Auth::id())
                    ->orderBy('date', 'desc');

        // Фильтр по статусу
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $appointments = $query->get();
        return view('appointments', compact('appointments'));
    }

    public function create()
    {
        // Берем всех питомцев ТЕКУЩЕГО пользователя
        $pets = Auth::user()->pets; 
        
        // Берем всех врачей и все услуги из базы
        $doctors = \App\Models\Doctor::all();
        $services = \App\Models\Service::all();

        return view('create-appointment', compact('pets', 'doctors', 'services'));
    }

    // Сохранить новую запись
    public function store(Request $request)
    {
        $data = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'doctor_id' => 'required|exists:doctors,id',
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date',
            'time' => 'required',
        ]);

        // Создаем запись, привязанную к текущему пользователю
        Auth::user()->appointments()->create([
            'pet_id' => $data['pet_id'],
            'doctor_id' => $data['doctor_id'],
            'service_id' => $data['service_id'],
            'date' => $data['date'],
            'time' => $data['time'],
            'status' => 'Новая',
        ]);

        return redirect('/appointments')->with('success', 'Запись успешно создана!');
    }

    public function addReview(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->user_id === Auth::id() && $appointment->status == 'Завершена') {
            $request->validate([
                'review' => 'required|string|max:1000',
                'rating' => 'required|integer|min:1|max:5', 
            ]);
            
            $appointment->review = $request->review;
            $appointment->rating = $request->rating; 
            $appointment->save();
            
            return back()->with('success', 'Отзыв успешно добавлен!');
        }

        return back()->withErrors(['review' => 'Вы не можете оставить отзыв для этой записи.']);
    }

    public function priceList()
    {
        $services = \App\Models\Service::all();
        $doctors = \App\Models\Doctor::all();
        return view('price-list', compact('services', 'doctors'));
    }

    public function reviews()
    {
        $reviews = \App\Models\Appointment::whereNotNull('review')
                    ->orderBy('updated_at', 'desc')
                    ->get();
        return view('reviews', compact('reviews'));
    }

    // ВОТ ЭТОТ МЕТОД НУЖНО ДОБАВИТЬ (его не хватало)
    public function cancel($id)
    {
        $appointment = Appointment::findOrFail($id);

        // Проверяем, что это запись текущего пользователя и она еще не завершена
        if ($appointment->user_id === Auth::id() && in_array($appointment->status, ['Новая', 'Подтверждена'])) {
            $appointment->status = 'Отменена';
            $appointment->save();
            return back()->with('success', 'Запись отменена.');
        }

        return back()->withErrors(['error' => 'Вы не можете отменить эту запись.']);
    }

        public function catalog(Request $request)
    {
        $categories = \App\Models\Service::whereNotNull('category')->distinct()->pluck('category');
        $query = \App\Models\Service::query();

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $services = $query->get();
        return view('catalog', compact('services', 'categories'));
    }

        public function showService($id)
    {
        $service = \App\Models\Service::findOrFail($id);
        return view('service-detail', compact('service'));
    }
    
}