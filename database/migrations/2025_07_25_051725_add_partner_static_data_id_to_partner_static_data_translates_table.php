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
        Schema::table('partner_static_data_translates', function (Blueprint $table) {
            $table->unsignedBigInteger('partner_static_data_id');
            $table->foreign('partner_static_data_id', 'psd_fk')  // короткое имя ключа
                ->references('id')->on('partner_static_data')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('partner_static_data_translates', function (Blueprint $table) {
            //
        });
    }
};
