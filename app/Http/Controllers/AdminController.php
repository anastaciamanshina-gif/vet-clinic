<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Панель администратора: все записи + фильтры + списки услуг/врачей
     */
    public function index(Request $request)
    {
        $query = Appointment::with(['user', 'pet', 'doctor', 'service'])
                            ->orderBy('id', 'asc');

        // Фильтр по статусу
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Фильтр по дате
        if ($request->has('date') && $request->date != '') {
            $query->where('date', $request->date);
        }

        $appointments = $query->get();
        $services     = Service::all();
        $doctors      = Doctor::all();

        return view('admin-appointments', compact('appointments', 'services', 'doctors'));
    }

    /**
     * Смена статуса записи (Подтвердить / Отменить / Завершить)
     */
    public function updateStatus(Request $request, $id)
    {
        $application = Appointment::findOrFail($id);
        $application->status = $request->status;
        $application->save();

        return back()->with('success', 'Статус обновлён!');
    }

    // ============================================================
    //  УСЛУГИ (CRUD)
    // ============================================================

        public function storeService(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string', 
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $service = new Service();
        $service->name  = $request->name;
        $service->price = $request->price;
        $service->category = $request->category ?? 'Разное';
        $service->description = $request->description; 


        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/services'), $filename); // Сохраняем в папку images/services
            $service->image = 'images/services/' . $filename;
        }

        $service->save();

        return back()->with('success', 'Услуга добавлена!');
    }

    public function updateService(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $service = Service::findOrFail($id);
        $service->name  = $request->name;
        $service->price = $request->price;
        $service->category = $request->category ?? 'Разное';
        $service->description = $request->description;

        if ($request->hasFile('image')) {
            // Удаляем старую картинку, если она была
            if ($service->image && file_exists(public_path($service->image))) {
                unlink(public_path($service->image));
            }
            
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/services'), $filename);
            $service->image = 'images/services/' . $filename;
        }

        $service->save();

        return back()->with('success', 'Услуга обновлена!');
    }

    public function destroyService($id)
    {
        Service::findOrFail($id)->delete();

        return back()->with('success', 'Услуга удалена!');
    }

    // ============================================================
    //  ВРАЧИ (CRUD) + автоматическое создание учётки
    // ============================================================

    public function storeDoctor(Request $request)
{
     $request->validate([
            'fio'            => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'avatar'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'services'       => 'nullable|array', // Добавили валидацию для услуг
            'services.*'     => 'exists:services,id',
        ]);

        $doctor = new Doctor();
        $doctor->fio            = $request->fio;
        $doctor->specialization = $request->specialization;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('avatars'), $filename);
            $doctor->avatar = 'avatars/' . $filename;
        }
        $doctor->save();

        // ВОТ ГЛАВНАЯ СТРОЧКА: сохраняем выбранные услуги в связующую таблицу
        $doctor->services()->sync($request->services);

        // ... дальше твой код создания пользователя (он не меняется)
        $maxNum = 0;
        foreach (User::where('login', 'like', 'doctor%')->where('role', 'doctor')->pluck('login') as $login) {
            $num = (int) str_replace('doctor', '', $login);
            if ($num > $maxNum) $maxNum = $num;
        }
        $newLogin = 'doctor' . ($maxNum + 1);

        $user = new User();
        $user->login     = $newLogin;
        $user->password  = Hash::make('12345678');
        $user->fio       = $request->fio;
        $user->phone     = '8(999)000-00-00';
        $user->email     = $newLogin . '@clinic.ru';
        $user->role      = 'doctor';
        $user->doctor_id = $doctor->id;
        $user->avatar    = $doctor->avatar;
        $user->save();

        return back()->with('success', "Специалист добавлен! Логин для входа: {$newLogin}, пароль: 12345678");
}

public function updateDoctor(Request $request, $id)
{
    $request->validate([
            'fio'            => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'avatar'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'services'       => 'nullable|array', // Добавили валидацию
            'services.*'     => 'exists:services,id',
        ]);

        $doctor = Doctor::findOrFail($id);
        $doctor->fio            = $request->fio;
        $doctor->specialization = $request->specialization;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('avatars'), $filename);
            
            if ($doctor->avatar && file_exists(public_path($doctor->avatar))) {
                unlink(public_path($doctor->avatar));
            }

            $doctor->avatar = 'avatars/' . $filename;
        }
        $doctor->save();

        // ВОТ ГЛАВНАЯ СТРОЧКА: обновляем услуги врача
        $doctor->services()->sync($request->services);

        User::where('doctor_id', $doctor->id)->where('role', 'doctor')->update([
            'fio'    => $request->fio,
            'avatar' => $doctor->avatar,
        ]);

        return back()->with('success', 'Данные специалиста обновлены!');
}

    public function destroyDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);

        // Удаляем связанного пользователя (учётку врача)
        User::where('doctor_id', $doctor->id)
            ->where('role', 'doctor')
            ->delete();

        $doctor->delete();

        return back()->with('success', 'Специалист удалён!');
    }
}