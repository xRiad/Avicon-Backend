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
        Schema::create('vacancy_type_translates', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('locale')->index();
            $table->foreignId('vacancy_type_id')->constrained('vacancy_types')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacancy_type_translates');
    }
};
