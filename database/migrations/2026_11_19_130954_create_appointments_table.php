<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            
            // Связи (внешние ключи)
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Кто записался (владелец)
            $table->foreignId('pet_id')->constrained()->onDelete('cascade'); // Какой питомец
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade'); // К какому врачу
            $table->foreignId('service_id')->constrained()->onDelete('cascade'); // Какая услуга

            // Данные записи
            $table->date('date'); // Дата приема
            $table->time('time'); // Время приема
            $table->string('status')->default('Новая'); // Новая, Подтверждена, Завершена, Отменена
            $table->text('review')->nullable(); // Отзыв (появляется после завершения)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
