<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use Illuminate\Support\Facades\Auth;

class PetController extends Controller
{
     // Показать форму добавления питомца
    public function create()
    {
        return view('create-pet');
    }

    // Сохранить питомца в базу
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:0',
        ]);

        // Создаем питомца, привязанного к текущему пользователю
        Auth::user()->pets()->create([
            'name' => $data['name'],
            'species' => $data['species'],
            'breed' => $data['breed'] ?? null,
            'age' => $data['age'] ?? null,
        ]);

        // Возвращаемся на страницу создания записи
        return redirect('/appointments/create')->with('success', 'Питомец успешно добавлен!');
    }
}
