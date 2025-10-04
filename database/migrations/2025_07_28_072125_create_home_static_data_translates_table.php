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
        Schema::create('home_static_data_translates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_static_data_id')->constrained('home_static_data')->onDelete('cascade');
            $table->string('title_top');
            $table->text('description_top');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_static_data_translates');
    }
};
