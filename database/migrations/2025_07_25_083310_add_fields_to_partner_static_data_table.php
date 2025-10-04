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
        Schema::table('partner_static_data', function (Blueprint $table) {
            $table->integer('number_of_partners');
            $table->integer('number_of_local_partners');
            $table->integer('number_of_international_partners');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('partner_static_data', function (Blueprint $table) {
            //
        });
    }
};
