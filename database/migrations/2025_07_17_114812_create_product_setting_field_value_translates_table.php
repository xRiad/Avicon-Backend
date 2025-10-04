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
        Schema::create('product_setting_field_value_translates', function (Blueprint $table) {
            $table->id();
            $table->string('field');
            $table->string('value');
            $table->string('locale')->index();
            $table->unsignedBigInteger('product_setting_field_value_id');
            $table->foreign('product_setting_field_value_id', 'fk_product_setting_field_value')
                ->references('id')
                ->on('product_setting_field_values')
                ->onDelete('cascade');
                        $table->timestamps();
                    });
                }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_setting_field_value_translates');
    }
};
