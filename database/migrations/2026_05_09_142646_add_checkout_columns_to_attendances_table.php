<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Cek apakah kolom time_out belum ada, jika belum maka buat
            if (!Schema::hasColumn('attendances', 'time_out')) {
                $table->time('time_out')->nullable()->after('time_in');
            }
            
            // Cek apakah kolom photo_out belum ada, jika belum maka buat
            if (!Schema::hasColumn('attendances', 'photo_out')) {
                $table->string('photo_out')->nullable()->after('time_in');
            }
        });
    }

    public function down()
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (Schema::hasColumn('attendances', 'time_out')) {
                $table->dropColumn('time_out');
            }
            if (Schema::hasColumn('attendances', 'photo_out')) {
                $table->dropColumn('photo_out');
            }
        });
    }
};