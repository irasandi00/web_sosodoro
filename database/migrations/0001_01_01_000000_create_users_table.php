<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique(); // Hanya username
            $table->string('nip')->unique();
            $table->string('password'); // Akan diisi hash dari NIP
            $table->enum('role', ['admin', 'user'])->default('user');
            $table->boolean('is_active')->default(false); // Status ACC
            $table->rememberToken();
            $table->timestamps();
        });

        // Tabel default Laravel lainnya (password_reset_tokens, sessions) biarkan saja
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
