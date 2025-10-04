<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('who_we_are_translates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('who_we_are_id')->constrained('who_we_ares')->onDelete('cascade');
            $table->string('locale')->index();
            $table->text('text_first')->nullable();
            $table->text('text_second')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('who_we_are_translates');
    }
};
