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
        Schema::table('facility_property', function (Blueprint $table) {
            $table->dropForeign(['property_id']);
            $table->dropForeign(['facility_id']);

            $table->dropColumn('property_id');
            $table->dropColumn('facility_id');
        });

        Schema::table('facility_property', function (Blueprint $table) {
            $table->foreignUuid('property_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignUuid('facility_id')
                ->constrained()
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facility_property', function (Blueprint $table) {
            $table->foreignUuid('property_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignUuid('facility_id')
                ->constrained()
                ->cascadeOnDelete();
        });
    }
};
