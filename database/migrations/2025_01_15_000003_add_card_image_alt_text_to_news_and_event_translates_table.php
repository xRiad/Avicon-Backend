<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news_and_event_translates', function (Blueprint $table) {
            $table->string('card_image_alt_text')->nullable()->after('image_2_alt_text');
        });
    }

    public function down(): void
    {
        Schema::table('news_and_event_translates', function (Blueprint $table) {
            $table->dropColumn('card_image_alt_text');
        });
    }
};
