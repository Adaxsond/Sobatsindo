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
        Schema::create('payroll_histories', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->integer('bulan');
        $table->integer('tahun');
        $table->string('kategori_pegawai');
        $table->decimal('gaji_pokok', 15, 2)->default(0);
        $table->decimal('t_jabatan', 15, 2)->default(0);
        $table->decimal('t_fungsional', 15, 2)->default(0);
        $table->decimal('t_transport', 15, 2)->default(0);
        $table->decimal('potongan_bpjs', 15, 2)->default(0);
        $table->decimal('potongan_absen', 15, 2)->default(0);
        $table->decimal('total_take_home_pay', 15, 2)->default(0);
        $table->enum('status_pencairan', ['draft_keuangan', 'pending_warek', 'approved_rektor', 'paid'])->default('draft_keuangan');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_histories');
    }
};
