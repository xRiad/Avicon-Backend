<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('career_page_dynamic_data_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('career_page_dynamic_data_id');
            $table->string('locale')->index();
            $table->string('title');
            $table->timestamps();

            $table->foreign('career_page_dynamic_data_id', 'career_dynamic_fk')
                ->references('id')
                ->on('career_page_dynamic_data')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_page_dynamic_data_translates');
    }
};
