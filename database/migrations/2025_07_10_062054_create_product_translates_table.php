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
        // Products inner translates
        // Product inner (only images not to translate) 

            // $table->foreignId('product_inner_id')->constrained('product_inners')->onDelete('cascade');
            // $table->string('locale')->index();
            // $table->string('title');
            // $table->longText('description');
            // $table->string('slug');
            // $table->string('seo_title')->nullable();
            // $table->longText('seo_keywords')->nullable();
            // $table->longText('seo_description')->nullable();
            // $table->string('image_alt_text_1')->nullable(); 
            // $table->string('image_alt_text_2')->nullable();
            // $table->string('image_alt_text_3')->nullable();
        Schema::create('product_translates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('locale')->index();
            $table->string('image_alt_text')->index();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_translates');
    }
};
