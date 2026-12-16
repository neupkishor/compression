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
        Schema::create('property_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('request_type')->nullable();
            $table->string('property_type')->nullable();
            $table->string('urgent')->nullable();
            $table->string('location')->nullable();
            $table->bigInteger('price')->nullable();
            $table->integer('car_parking_space')->nullable();
            $table->integer('no_of_bedrooms')->nullable();
            $table->string('property_size')->nullable();
            $table->text('description')->nullable();

            // Timestamps (created_at and updated_at)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_requests');
    }
};
