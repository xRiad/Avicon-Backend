<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('who_we_are_translates', function (Blueprint $table) {
            $table->string('bg_image_alt_text')->nullable()->after('text_second');
            $table->string('mobile_image_alt_text')->nullable()->after('bg_image_alt_text');
        });
    }

    public function down(): void {
        Schema::table('who_we_are_translates', function (Blueprint $table) {
            $table->dropColumn(['bg_image_alt_text', 'mobile_image_alt_text']);
        });
    }
};
