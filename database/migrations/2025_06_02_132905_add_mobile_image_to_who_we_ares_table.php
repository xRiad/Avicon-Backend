<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('who_we_ares', function (Blueprint $table) {
            $table->string('mobile_image')->nullable()->after('bg_image');
        });
    }

    public function down(): void {
        Schema::table('who_we_ares', function (Blueprint $table) {
            $table->dropColumn('mobile_image');
        });
    }
};
