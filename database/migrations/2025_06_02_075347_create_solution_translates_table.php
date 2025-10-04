<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('solution_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solution_id');
            $table->string('locale')->index();
            $table->string('title');
            $table->string('slug');
            $table->string('seo_title')->nullable();
            $table->longText('seo_keywords')->nullable();
            $table->longText('seo_description')->nullable();
            $table->longText('card_description')->nullable();
            $table->timestamps();

            $table->foreign('solution_id', 'solution_fk')
                  ->references('id')->on('solutions')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solution_translates');
    }
};
