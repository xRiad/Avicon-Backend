<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('benefits_of_our_solutions', function (Blueprint $table) {
            $table->boolean('status')->default(true)->after('solution_id');
            $table->integer('order')->default(0)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('benefits_of_our_solutions', function (Blueprint $table) {
            $table->dropColumn(['status', 'order']);
        });
    }
};
