<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('career_page_static_data_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('career_page_static_data_id');
            $table->string('locale')->index();
            $table->text('title')->nullable();
            $table->text('text')->nullable();
            $table->string('image_alt_text')->nullable();
            $table->timestamps();

            $table->foreign('career_page_static_data_id', 'career_static_fk')
                ->references('id')
                ->on('career_page_static_data')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_page_static_data_translates');
    }
};
