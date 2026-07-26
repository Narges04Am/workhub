<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('bookings')
            ->whereIn('status', ['confirmed', 'approved', 'completed'])
            ->update(['status' => 'paid']);

        // تغییر ENUM
        DB::statement("
            ALTER TABLE bookings
            MODIFY status ENUM('pending', 'paid', 'cancelled')
            DEFAULT 'pending'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE bookings
            MODIFY status ENUM(
                'pending',
                'paid',
                'confirmed',
                'approved',
                'completed',
                'cancelled'
            ) DEFAULT 'pending'
        ");
    }
};