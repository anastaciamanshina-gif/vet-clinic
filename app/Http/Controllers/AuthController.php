<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Показать форму входа
    public function login(){
        return view('autorise');
    }

    // Показать форму регистрации
    public function registr(){
        return view('regist');
    }

    // ОБРАБОТКА РЕГИСТРАЦИИ
    public function Regist(Request $request){
        // Валидация (проверка данных)
        $data = $request->validate([
            'login' => ['required', 'min:6', 'regex:/^[a-zA-Z0-9]+$/', 'unique:users,login'],
            'password' => 'required|min:8',
            'fio' => ['required', 'regex:/^[А-Яа-яЁё\s]+$/'],
            'phone' => ['required', 'regex:/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/'],
            'email' => 'required|email|unique:users,email',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // до 2 МБ

        ], [
            // Русские сообщения об ошибках
            'login.required' => 'Пожалуйста, введите логин.',
            'login.regex' => 'Логин должен содержать только латинские буквы и цифры.',
            'login.unique' => 'Пользователь с таким логином уже существует.',
            'password.required' => 'Пожалуйста, введите пароль.',
            'password.min' => 'Пароль должен быть не менее 8 символов.',
            'fio.required' => 'Пожалуйста, введите ФИО.',
            'fio.regex' => 'ФИО должно содержать только кириллицу и пробелы.',
            'phone.required' => 'Пожалуйста, введите телефон.',
            'phone.regex' => 'Телефон должен быть в формате 8(999)999-99-99.',
            'email.required' => 'Пожалуйста, введите Email.',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'email.unique' => 'Этот Email уже используется.',
        ]);

        // Создание пользователя
        $user = new User;
        $user->login = $data['login'];
        $user->password = $data['password']; // Хешируется автоматически (в модели стоит 'hashed')
        $user->fio = $data['fio'];
        $user->phone = $data['phone'];
        $user->email = $data['email'];
        $user->role = 'owner';

        if ($request->hasFile('avatar')) {
    $file = $request->file('avatar');
    $filename = time() . '.' . $file->getClientOriginalExtension();
    $file->move(public_path('avatars'), $filename);
    $user->avatar = 'avatars/' . $filename;
}
        
        // Если в курсовой нужна роль, добавь: $user->role = 'owner';
        $user->save();

        return redirect('/login')->with('success', 'Вы успешно зарегистрированы!');
    }

    // ОБРАБОТКА АВТОРИЗАЦИИ
    public function AuthLogin(Request $request){
         $credentials = $request->validate([
            'login' => 'required',
            'password' => 'required',
        ], [
            'login.required' => 'Пожалуйста, введите логин.',
            'password.required' => 'Пожалуйста, введите пароль.',
        ]);

        if (Auth::attempt($credentials)){
            $request->session()->regenerate();
            $user = Auth::user();

            // Если это админ
            if ($user->role === 'admin') {
                $request->session()->put('is_admin', true);
                return redirect('/admin/appointments');
            }

            // Если это врач
            if ($user->role === 'doctor') {
                return redirect('/doctor/appointments');
            }

            // Иначе — владелец
            return redirect('/appointments');
        }

        return back()->withErrors([
            'login' => 'Неверный логин или пароль',
        ]);
    }

    // ВЫХОД
    public function logout(Request $request)
    {
        Auth::logout(); 
        $request->session()->invalidate(); 
        $request->session()->regenerateToken();
        return redirect('/login'); 
    }
}
