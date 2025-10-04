<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('adventage_translates', function (Blueprint $table) {
            $table->string('icon_alt_text')->nullable();
        });
    }

    public function down()
    {
        Schema::table('adventage_translates', function (Blueprint $table) {
            $table->dropColumn('icon_alt_text');
        });
    }
}; 