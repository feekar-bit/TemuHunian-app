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
        Schema::create('housing_projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->string('district');
            $table->string('city');
            $table->string('province');
            $table->text('description')->nullable();
            $table->decimal('price_start', 15, 2);
            $table->decimal('price_end', 15, 2);
            $table->string('developer')->nullable(); // ✅ tambah
            $table->string('image')->nullable();     // ✅ tambah
            $table->enum('status', ['available','sold','preorder'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housing_projects');
    }
};
