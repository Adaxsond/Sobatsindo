<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Mengubah batasan ENUM untuk menerima wfh dan wfa
        DB::statement("ALTER TABLE leaves MODIFY COLUMN type ENUM('cuti', 'izin', 'sakit', 'wfh', 'wfa') NOT NULL");
    }

public function down()
    {
        // Mengembalikan ke awal (opsional)
        DB::statement("ALTER TABLE leaves MODIFY COLUMN type ENUM('cuti', 'izin', 'sakit') NOT NULL");
    }
};
