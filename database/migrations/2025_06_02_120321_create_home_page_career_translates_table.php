<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('home_page_career_translates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_page_career_id')->constrained('home_page_careers')->onDelete('cascade');
            $table->string('locale')->index();
            $table->longText('text')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('home_page_career_translates');
    }
};
