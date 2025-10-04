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
        Schema::create('certificate_static_data_translates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('certificate_static_data_id');
            $table->foreign('certificate_static_data_id', 'certificate_static_data_fk')
                ->references('id')
                ->on('certificate_static_data')
                ->onDelete('cascade');
            $table->text('title')->nullable();
            $table->string('locale');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate_static_data_translates');
    }
};
