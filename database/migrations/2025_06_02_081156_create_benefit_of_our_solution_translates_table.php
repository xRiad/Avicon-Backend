<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('benefit_of_our_solution_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('benefits_of_our_solution_id');
            $table->string('locale')->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('benefits_of_our_solution_id', 'bos_fk')
                  ->references('id')
                  ->on('benefits_of_our_solutions')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('benefit_of_our_solution_translates');
    }
};
