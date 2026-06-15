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
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('guest_name')->nullable()->after('total_guests');
            $table->string('guest_phone')->nullable()->after('guest_name');
            $table->text('guest_address')->nullable()->after('guest_phone');
        });

        // Update enum to include Rejected
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('Pending', 'Waiting Payment', 'Paid', 'Confirmed', 'Checked In', 'Checked Out', 'Cancelled', 'Expired', 'Rejected') DEFAULT 'Pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('Pending', 'Waiting Payment', 'Paid', 'Confirmed', 'Checked In', 'Checked Out', 'Cancelled', 'Expired') DEFAULT 'Pending'");

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['guest_name', 'guest_phone', 'guest_address']);
        });
    }
};
