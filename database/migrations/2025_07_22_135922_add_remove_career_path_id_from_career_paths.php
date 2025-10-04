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
        Schema::table('career_path_translates', function (Blueprint $table) {
            $table->dropColumn('career_path_id');
            $table->foreignId('career_path_id')->constrained('career_paths')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('career_paths', function (Blueprint $table) {
            //
        });
    }
};
