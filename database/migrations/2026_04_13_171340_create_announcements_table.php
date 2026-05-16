<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id(); // [cite: 3344]
            $table->foreignId('series_id')->constrained()->onDelete('cascade'); // Зв'язок із серіалом [cite: 3345, 3350]
            $table->string('headline'); // Заголовок новини [cite: 3119]
            $table->text('content'); // Текст анонсу [cite: 3119]
            $table->timestamps(); // [cite: 3353]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
