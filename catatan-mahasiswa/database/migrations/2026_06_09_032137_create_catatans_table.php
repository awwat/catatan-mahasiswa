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
        Schema::create('catatans', function (Blueprint $table) {
            $table->id(); // Membuat kolom ID otomatis sebagai Primary Key 
            $table->string('judul'); // Membuat kolom judul dengan tipe VARCHAR 
            $table->text('isi'); // Membuat kolom isi dengan tipe TEXT 
            $table->timestamps(); // Membuat kolom otomatis created_at dan updated_at 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catatans'); // Menghapus tabel jika dilakukan rollback 
    }
};