<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    // Расписание врача
    public function index(Request $request)
    {
        $doctorId = Auth::user()->doctor_id;
        $query = Appointment::where('doctor_id', $doctorId)->orderBy('date', 'asc')->orderBy('time', 'asc');

        // Если выбрана дата — фильтруем
        if ($request->has('date') && $request->date != '') {
            $query->where('date', $request->date);
        }

        $appointments = $query->get();
        return view('doctor-appointments', compact('appointments'));
    }

        // Смена статуса записи врачом
    public function updateStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        
        // Проверяем, что это запись именно этого врача
        if ($appointment->doctor_id === Auth::user()->doctor_id) {
            $appointment->status = $request->status;
            $appointment->save();
            return back()->with('success', 'Статус обновлен!');
        }

        return back()->withErrors(['error' => 'Вы не можете менять эту запись.']);
    }

        // Показать карточку животного
    public function editPet($id)
    {
        $pet = \App\Models\Pet::findOrFail($id);
        // Проверка: врач может смотреть только своих пациентов
        $hasAppointment = \App\Models\Appointment::where('pet_id', $id)
                            ->where('doctor_id', Auth::user()->doctor_id)
                            ->exists();
        if (!$hasAppointment) {
            return redirect('/doctor/appointments')->withErrors(['error' => 'У вас нет доступа к этому пациенту.']);
        }
        return view('doctor-pet-card', compact('pet')); // <--- Тут передается только $pet
    }

    // Сохранить карточку
    public function updatePet(Request $request, $id)
    {
         $pet = \App\Models\Pet::findOrFail($id);
        
        $pet->update([
            'anamnesis' => $request->anamnesis,
            'diagnosis' => $request->diagnosis,
            'prescriptions' => $request->prescriptions,
        ]);

        return back()->with('success', 'Карточка обновлена!');
    }
}
