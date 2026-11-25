<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;


class AdminController extends Controller
{
     public function index(Request $request)
    {
         $query = Appointment::with(['user', 'pet', 'doctor', 'service'])->orderBy('id', 'asc');

        // Фильтр по статусу
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Фильтр по дате
        if ($request->has('date') && $request->date != '') {
            $query->where('date', $request->date);
        }

        $appointments = $query->get();
        return view('admin-appointments', compact('appointments'));
    }

    // Смена статуса записи
    public function updateStatus(Request $request, $id)
    {
        $application = Appointment::findOrFail($id);
        $application->status = $request->status;
        $application->save();

        return back()->with('success', 'Статус обновлен!');
    }
}
