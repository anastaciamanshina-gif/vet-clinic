<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
     use HasFactory;

    protected $fillable = [
        'user_id',
        'pet_id',
        'doctor_id',
        'service_id',
        'date',
        'time',
        'status',
        'review',
        'rating',
        'anamnesis',     // Добавили
        'diagnosis',     // Добавили
        'prescriptions', // Добавили
    ];

    // Связь: Запись принадлежит владельцу
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Связь: Запись относится к питомцу
    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    // Связь: Запись относится к врачу
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    // Связь: Запись относится к услуге
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
