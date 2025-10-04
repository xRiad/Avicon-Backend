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
        Schema::create('product_setting_field_values', function (Blueprint $table) {
            $table->id();
            // $table->boolean('status')->default(true);
            // $table->integer('order')->default(0);
            $table->foreignId('product_setting_tab_id')->constrained('product_setting_tabs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_setting_field_values');
    }
};
