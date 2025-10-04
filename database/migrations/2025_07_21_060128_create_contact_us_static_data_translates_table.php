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
        Schema::create('contact_us_static_data_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contact_us_static_data_id');
            $table->string('locale');
            $table->string('title')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
            $table->foreign('contact_us_static_data_id', 'cusd_fk')
                ->references('id')
                ->on('contact_us_static_data')
                ->onDelete('cascade');
                });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_us_static_data_translates');
    }
};
