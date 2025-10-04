<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('we_offer_translates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('we_offer_id')->constrained('we_offers')->onDelete('cascade');
            $table->string('locale')->index();
            $table->longText('text_first')->nullable();
            $table->longText('text_second')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('we_offer_translates');
    }
};
