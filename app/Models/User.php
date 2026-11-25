<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Поля, которые разрешено сохранять в базу
        protected $fillable = [
        'login', 'password', 'fio', 'phone', 'email', 'role', 'doctor_id', 'avatar',
    ];

    // Поля, которые скрываются при выводе (чтобы пароль не попал в JSON)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Настройки приведения типов
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Laravel сам захеширует пароль при сохранении
        ];
    }

    // --- СВЯЗИ ДЛЯ КУРСОВОЙ (ВЕТКЛИНИКА) ---

    // У одного пользователя может быть много питомцев
    public function pets()
    {
        return $this->hasMany(Pet::class);
    }

    // У одного пользователя может быть много записей на прием
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}