<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('species', 50);          // Kucing, Anjing, Kelinci, Lainnya
            $table->string('breed', 100)->nullable();
            $table->string('gender', 10)->nullable(); // Jantan | Betina
            $table->string('age', 50)->nullable();    // contoh: "2 tahun"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
