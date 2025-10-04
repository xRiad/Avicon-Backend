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
        Schema::create('award_translates', function (Blueprint $table) {
            $table->id();
            // $table->unsignedBigInteger('award_id');
            $table->string('locale')->index();
            $table->string('title');
            $table->string('image_alt_text')->nullable();
            $table->timestamps();

            // $table->foreign('award_id', 'award_fk')
            //     ->references('id')
            //     ->on('certificates')
            //     ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('award_translates');
    }
};
