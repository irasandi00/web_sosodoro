<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_resmis', function (Blueprint $table) {
            $table->id();
            $table->string('kategori'); // Pengajuan Survei, Izin Penelitian, atau KEPK
            $table->string('file_path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_resmis');
    }
};
