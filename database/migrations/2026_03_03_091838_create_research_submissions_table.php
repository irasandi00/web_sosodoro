<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Relasi ke tabel users
            $table->string('jenis_pengajuan'); // Survei, Izin, atau KEPK
            $table->string('nama_lengkap');
            $table->string('identitas'); // NIP/NIK
            $table->string('no_telp');
            $table->string('email');
            $table->string('asal_instansi');
            $table->text('judul_penelitian');
            $table->string('file_path'); // Alamat file yang diupload disimpan di sini
            $table->enum('status', ['pending', 'diproses', 'selesai', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_submissions');
    }
};
