<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    // Поля, которые разрешено сохранять
        protected $fillable = [
        'user_id', 'name', 'species', 'breed', 'age', 'anamnesis', 'diagnosis', 'prescriptions',
    ];

    // Связь: Питомец принадлежит одному пользователю (владельцу)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
