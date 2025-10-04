<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('partner_testimonial_translates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_testimonial_id')->constrained('partner_testimonials')->onDelete('cascade');
            $table->string('locale')->index();
            $table->string('full_name');
            $table->string('position');
            $table->text('comment');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('partner_testimonial_translates');
    }
};
