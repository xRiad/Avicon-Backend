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
        Schema::table('award_translates', function (Blueprint $table) {
            $table->unsignedBigInteger('award_id');
            $table->foreign('award_id', 'award_fk')
                ->references('id')
                ->on('awards')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('award_translates', function (Blueprint $table) {
            //
        });
    }
};
