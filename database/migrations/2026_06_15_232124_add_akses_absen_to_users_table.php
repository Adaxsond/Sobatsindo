<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('akses_wfo')->default(0)->after('kategori_pegawai');
            $table->boolean('akses_lembur')->default(0)->after('akses_wfo');
            $table->boolean('akses_sks')->default(0)->after('akses_lembur');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['akses_wfo', 'akses_lembur', 'akses_sks']);
        });
    }
};