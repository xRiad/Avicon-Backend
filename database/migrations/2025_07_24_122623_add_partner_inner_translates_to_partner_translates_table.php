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
        Schema::table('partner_translates', function (Blueprint $table) {
            $table->longText('page_header')->nullable();
            $table->longText('page_footer')->nullable();
            $table->string('image_2_alt_text')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->string('seo_description')->nullable();
            $table->string('overview_title')->nullable();
            $table->string('overview_description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('partner_translates', function (Blueprint $table) {
            //
        });
    }
};
