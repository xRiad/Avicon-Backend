<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('news_and_event_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('news_and_event_id');
            $table->string('locale')->index();
            $table->text('title');
            $table->text('card_description');
            $table->string('image_alt_text')->nullable();
            $table->longText('description');
            $table->timestamps();

            $table->foreign('news_and_event_id', 'nae_fk')
                ->references('id')->on('news_and_events')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_and_event_translates');
    }
};
