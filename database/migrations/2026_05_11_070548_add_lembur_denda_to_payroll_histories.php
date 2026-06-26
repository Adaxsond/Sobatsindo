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
        Schema::table('payroll_histories', function (Blueprint $table) {
            $table->decimal('t_lembur', 15, 2)->default(0)->after('t_transport');
            $table->decimal('potongan_denda', 15, 2)->default(0)->after('potongan_bpjs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payroll_histories', function (Blueprint $table) {
            //
        });
    }
};
