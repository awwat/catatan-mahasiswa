<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {    
        Schema::table('catatans', function (Blueprint $table) {        
            $table->date('tanggal')->nullable(); // Menambahkan kolom tanggal [cite: 354]
            $table->string('kategori')->nullable(); // Menambahkan kolom kategori [cite: 354]
        });
    }

    public function down(): void
    {    
        Schema::table('catatans', function (Blueprint $table) {        
            $table->dropColumn('tanggal'); // Menghapus kolom tanggal jika rollback [cite: 354]
            $table->dropColumn('kategori'); // Menghapus kolom kategori jika rollback [cite: 354]
        }); // Perbaikan: Menambahkan penutup tanda kurung yang terputus di draf awal
    }
};