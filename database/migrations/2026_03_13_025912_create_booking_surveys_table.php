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
        Schema::create('booking_surveys', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();

            $table->foreignId('housing_project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('house_type_id')->constrained()->cascadeOnDelete();

            $table->string('visitor_name');
            $table->string('visitor_phone');
            $table->string('visitor_email')->nullable();

            $table->date('schedule_date');
            $table->time('schedule_time');

            $table->text('notes')->nullable();

            $table->string('status')->default('pending');
            $table->text('admin_note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_surveys');
    }
};
