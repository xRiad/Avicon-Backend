<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('why_join_avicom_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('why_join_avicom_id');
            $table->string('locale')->index();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->string('image_alt_text')->nullable();
            $table->timestamps();

            $table->foreign('why_join_avicom_id', 'wja_fk')
                ->references('id')
                ->on('why_join_avicoms')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('why_join_avicom_translates');
    }
};
