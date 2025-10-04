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
        Schema::create('partner_static_data_translates', function (Blueprint $table) {
            $table->id();
            $table->string('locale');
            // $table->string('number_of_partners');
            // $table->string('number_of_local_partners');
            // $table->string('number_of_international_partners');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_static_data_translates');
    }
};
