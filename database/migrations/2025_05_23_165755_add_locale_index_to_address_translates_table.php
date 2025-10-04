<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('address_translates', function (Blueprint $table) {
            $table->index('locale');
        });
    }

    public function down(): void
    {
        Schema::table('address_translates', function (Blueprint $table) {
            $table->dropIndex(['locale']);
        });
    }
};
