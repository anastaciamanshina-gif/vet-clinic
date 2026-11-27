<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\Doctor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Услуги (не создаст дубли)
        Service::firstOrCreate(
            ['name' => 'Первичный приём'],
            ['price' => 1500]
        );
        Service::firstOrCreate(
            ['name' => 'Вакцинация'],
            ['price' => 2000]
        );
        Service::firstOrCreate(
            ['name' => 'Анализы'],
            ['price' => 800]
        );

        // Врачи
        $doc1 = Doctor::firstOrCreate(
            ['fio' => 'Иванов Иван Иванович'],
            ['specialization' => 'Терапевт']
        );
        $doc2 = Doctor::firstOrCreate(
            ['fio' => 'Петрова Анна Сергеевна'],
            ['specialization' => 'Хирург']
        );

        // Аккаунты врачей
        User::firstOrCreate(
            ['login' => 'doctor1'],
            [
                'password' => Hash::make('12345678'),
                'fio' => 'Иванов Иван Иванович',
                'phone' => '8(999)111-11-11',
                'email' => 'doctor1@clinic.ru',
                'role' => 'doctor',
                'doctor_id' => $doc1->id,
            ]
        );

        User::firstOrCreate(
            ['login' => 'doctor2'],
            [
                'password' => Hash::make('12345678'),
                'fio' => 'Петрова Анна Сергеевна',
                'phone' => '8(999)222-22-22',
                'email' => 'doctor2@clinic.ru',
                'role' => 'doctor',
                'doctor_id' => $doc2->id,
            ]
        );

        // Админ
        User::firstOrCreate(
            ['login' => 'Conf2027'],
            [
                'password' => Hash::make('Demo77'),
                'fio' => 'Администратор',
                'phone' => '8(999)000-00-00',
                'email' => 'admin@clinic.ru',
                'role' => 'admin',
            ]
        );
    }
}