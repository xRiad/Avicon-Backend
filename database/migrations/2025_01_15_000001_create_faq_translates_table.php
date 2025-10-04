<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faq_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('faq_id');
            $table->string('locale')->index();
            $table->text('question');
            $table->longText('answer');
            $table->timestamps();

            $table->foreign('faq_id', 'faq_translate_fk')
                ->references('id')
                ->on('faqs')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faq_translates');
    }
};
