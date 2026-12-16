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
        Schema::create('properties', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 8)->unique();
            $table->enum('type', ['land', 'apartment', 'house', 'commercialproperty']);
            $table->enum('for', ['sale', 'rent']);
            $table->string('name');
            $table->string('location');
            $table->integer('price');

            $table->string('area', 50)->nullable();
            $table->json('features')->nullable();
            $table->string('slug')->unique()->nullable();

            $table->integer('views')->default(0);
            $table->longtext('description')->nullable();
            $table->string('video_link')->nullable();
            $table->foreignUuid('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->boolean('is_featured');
            $table->boolean('is_premium');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
