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
        Schema::create('project_static_data_translates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_static_data_id')->constrained('project_static_data')->onDelete('cascade');
            $table->string('locale');
            $table->string('text_left');
            $table->string('text_right');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_static_data_translates');
    }
};
