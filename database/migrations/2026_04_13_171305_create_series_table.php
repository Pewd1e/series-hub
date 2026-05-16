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
        Schema::create('series', function (Blueprint $table) {
            $table->id(); // [cite: 3303]
            $table->string('title'); // Назва серіалу [cite: 3304, 3317]
            $table->text('description'); // Опис [cite: 3305, 3320]
            $table->string('poster')->nullable(); // Шлях до картинки-постера [cite: 3306, 3323]
            $table->string('streaming_service'); // Сервіс: Netflix, HBO тощо [cite: 2119]
            $table->timestamps(); // [cite: 3307]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('series');
    }
};
