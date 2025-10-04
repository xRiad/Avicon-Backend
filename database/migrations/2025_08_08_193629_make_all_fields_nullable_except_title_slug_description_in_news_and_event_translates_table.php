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
        Schema::table('news_and_event_translates', function (Blueprint $table) {
            $table->text('card_description')->nullable()->change();
            $table->string('image_2_alt_text')->nullable()->change();
            $table->string('seo_title')->nullable()->change();
            $table->string('seo_description')->nullable()->change();
            $table->string('seo_keywords')->nullable()->change();
            $table->text('description_bottom')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news_and_event_translates', function (Blueprint $table) {
            $table->text('card_description')->nullable(false)->change();
            $table->string('image_2_alt_text')->nullable(false)->change();
            $table->string('seo_title')->nullable(false)->change();
            $table->string('seo_description')->nullable(false)->change();
            $table->string('seo_keywords')->nullable(false)->change();
            $table->text('description_bottom')->nullable(false)->change();
        });
    }
};
