<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('about_us_static_data_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('about_us_static_data_id');
            $table->string('locale')->index();
            $table->text('top_text')->nullable();
            $table->text('bottom_text')->nullable();
            $table->timestamps();

            $table->foreign('about_us_static_data_id', 'aboutus_fk')
                ->references('id')
                ->on('about_us_static_data')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_us_static_data_translates');
    }
};
