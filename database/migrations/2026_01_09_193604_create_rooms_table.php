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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();         // e.g. 101, A-12
            $table->string('type');                     // Single, Double, Suite
            $table->unsignedTinyInteger('capacity');    // 1..10
            $table->decimal('price_per_night', 10, 2);   // 50.00
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();   // storage path
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
