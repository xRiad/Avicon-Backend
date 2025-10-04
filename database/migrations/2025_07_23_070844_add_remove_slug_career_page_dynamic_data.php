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
        Schema::table('career_page_dynamic_data_translates', function (Blueprint $table) {
            if (Schema::hasColumn('career_page_dynamic_data_translates', 'slug')) {
                $table->dropColumn('slug');
            }
        });

        // Добавляем поле slug в career_page_dynamic_data
        Schema::table('career_page_dynamic_data', function (Blueprint $table) {
            if (!Schema::hasColumn('career_page_dynamic_data', 'slug')) {
                $table->string('slug')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
            Schema::table('career_page_dynamic_data_translates', function (Blueprint $table) {
                if (!Schema::hasColumn('career_page_dynamic_data_translates', 'slug')) {
                    $table->string('slug')->nullable();
                }
            });

            // Удаляем slug из career_page_dynamic_data
            Schema::table('career_page_dynamic_data', function (Blueprint $table) {
                if (Schema::hasColumn('career_page_dynamic_data', 'slug')) {
                    $table->dropColumn('slug');
                }
            });
    }
};
