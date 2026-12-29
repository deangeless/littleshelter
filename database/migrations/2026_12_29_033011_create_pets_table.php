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
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('species_id')->constrained()->restrictOnDelete();
            $table->string('name', 100);
            $table->string('breed', 100)->nullable();
            $table->unsignedInteger('age_months');
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_adopted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
