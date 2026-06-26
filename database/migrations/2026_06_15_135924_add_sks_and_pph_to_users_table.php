<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kolom untuk ID Master Tarif SKS
            $table->unsignedBigInteger('tarif_sks_id')->nullable()->after('pendidikan_id');
            // Kolom untuk nominal persen PPh (misal: 2.5 atau 5)
            $table->decimal('pph_persen', 5, 2)->default(0)->after('tarif_sks_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['tarif_sks_id', 'pph_persen']);
        });
    }
};