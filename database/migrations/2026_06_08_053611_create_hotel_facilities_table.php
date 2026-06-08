<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotel_facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('icon')->nullable();
            $table->timestamps();
        });

        Schema::create('hotel_facility_mapping', function (Blueprint $table) {
            $table->foreignId('hotel_id')->constrained('hotels')->onDelete('cascade');
            $table->foreignId('facility_id')->constrained('hotel_facilities')->onDelete('cascade');
            $table->primary(['hotel_id', 'facility_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotel_facility_mapping');
        Schema::dropIfExists('hotel_facilities');
    }
};
