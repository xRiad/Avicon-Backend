<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('about_us_static_data_translates', function (Blueprint $table) {
            $table->string('image_alt_text')->nullable();
        });
    }

    public function down()
    {
        Schema::table('about_us_static_data_translates', function (Blueprint $table) {
            $table->dropColumn('image_alt_text');
        });
    }
}; 