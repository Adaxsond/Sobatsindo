<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('jenis_absen')->default('reguler')->after('status'); // reguler, lembur, mengajar
            $table->string('matkul')->nullable()->after('jenis_absen');
            $table->integer('jam_mengajar')->nullable()->after('matkul');
            $table->text('keterangan_lembur')->nullable()->after('jam_mengajar');
        });
    }

    public function down()
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['jenis_absen', 'matkul', 'jam_mengajar', 'keterangan_lembur']);
        });
    }
};