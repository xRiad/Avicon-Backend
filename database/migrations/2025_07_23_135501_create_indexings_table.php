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
        Schema::create('indexings', function (Blueprint $table) {
            $table->id();
            $table->boolean('index')->default(false);
            $table->boolean('follow')->default(false);
            $table->longtext('seo_scripts')->nullable();
            $table->longtext('seo_header')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indexings');
    }
};
