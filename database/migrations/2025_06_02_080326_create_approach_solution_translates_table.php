<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('approach_solution_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('approach_solution_id');
            $table->string('locale')->index();
            $table->string('title');
            $table->longText('text_top')->nullable();
            $table->longText('text_bottom')->nullable();
            $table->timestamps();

            $table->foreign('approach_solution_id', 'as_fk')
                ->references('id')->on('approach_solutions')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approach_solution_translates');
    }
};
