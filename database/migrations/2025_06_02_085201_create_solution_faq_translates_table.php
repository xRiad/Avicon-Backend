<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('solution_faq_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solution_faq_id');
            $table->string('locale')->index();
            $table->text('question');
            $table->longText('answer');
            $table->timestamps();

            $table->foreign('solution_faq_id', 'sfq_fk')
                ->references('id')
                ->on('solution_faqs')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solution_faq_translates');
    }
};
