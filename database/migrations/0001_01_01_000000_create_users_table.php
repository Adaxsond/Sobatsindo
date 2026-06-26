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
        // 1. TABEL USERS (Dengan struktur Enterprise kita)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->unique(); // Login via WhatsApp
            $table->string('email')->nullable(); 
            $table->string('password');
            $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
            
            // Profil & Komponen Gaji
            $table->enum('kategori_pegawai', ['struktural', 'dosen_dalam', 'dosen_luar', 'cs_satpam'])->nullable();
            $table->string('golongan')->nullable();
            $table->integer('masa_kerja_tahun')->default(0);
            $table->string('jabatan_struktural')->nullable();
            $table->boolean('tunjangan_fungsional')->default(false);
            $table->boolean('potong_bpjs')->default(false);
            
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. TABEL PASSWORD RESET (Bawaan Laravel)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // 3. TABEL SESSIONS (Bawaan Laravel untuk Login) - INI YANG HILANG!
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};