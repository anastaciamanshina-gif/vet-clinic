<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Услуги
        \App\Models\Service::create(['name' => 'Первичный приём', 'price' => 1500]);
        \App\Models\Service::create(['name' => 'Вакцинация', 'price' => 2000]);
        \App\Models\Service::create(['name' => 'Анализы', 'price' => 800]);

        // Врачи (справочник)
        $doc1 = \App\Models\Doctor::create(['fio' => 'Иванов Иван Иванович', 'specialization' => 'Терапевт']);
        $doc2 = \App\Models\Doctor::create(['fio' => 'Петрова Анна Сергеевна', 'specialization' => 'Хирург']);

        // Аккаунты врачей для входа
        \App\Models\User::create([
            'login' => 'doctor1',
            'password' => '12345678',
            'fio' => 'Иванов Иван Иванович',
            'phone' => '8(999)111-11-11',
            'email' => 'doctor1@clinic.ru',
            'role' => 'doctor',
            'doctor_id' => $doc1->id,
        ]);

        \App\Models\User::create([
            'login' => 'doctor2',
            'password' => '12345678',
            'fio' => 'Петрова Анна Сергеевна',
            'phone' => '8(999)222-22-22',
            'email' => 'doctor2@clinic.ru',
            'role' => 'doctor',
            'doctor_id' => $doc2->id,
        ]);

        // Админ
        \App\Models\User::create([
            'login' => 'Conf2027',
            'password' => 'Demo77',
            'fio' => 'Администратор',
            'phone' => '8(999)000-00-00',
            'email' => 'admin@clinic.ru',
            'role' => 'admin',
        ]);
    }
}
