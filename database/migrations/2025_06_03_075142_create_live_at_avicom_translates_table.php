<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('live_at_avicom_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('live_at_avicom_id');
            $table->string('locale')->index();
            $table->string('image_1_alt_text')->nullable();
            $table->string('image_2_alt_text')->nullable();
            $table->string('image_3_alt_text')->nullable();
            $table->timestamps();

            $table->foreign('live_at_avicom_id', 'laa_fk')
                ->references('id')
                ->on('live_at_avicoms')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_at_avicom_translates');
    }
};
