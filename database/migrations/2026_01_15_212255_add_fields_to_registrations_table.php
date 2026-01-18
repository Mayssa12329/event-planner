<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('MB_registrations', function (Blueprint $table) {
            $table->string('booking_reference')->unique()->nullable()->after('status');
            $table->text('cancellation_reason')->nullable()->after('booking_reference');
            $table->timestamp('cancelled_at')->nullable()->after('cancellation_reason');
            $table->integer('tickets_count')->default(1)->after('cancelled_at');
            $table->text('special_requests')->nullable()->after('tickets_count');
        });
    }

    public function down(): void
    {
        Schema::table('MB_registrations', function (Blueprint $table) {
            $table->dropColumn([
                'booking_reference',
                'cancellation_reason',
                'cancelled_at',
                'tickets_count',
                'special_requests'
            ]);
        });
    }
};