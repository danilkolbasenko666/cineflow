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
            $table->string('booking_number')->unique()->after('id');  // CF-140626
            $table->string('location')->nullable()->after('brief');  // Москва, парк Коломенское
            $table->decimal('prepayment', 10, 2)->default(0)->after('total_price');  // 6000.00
            $table->decimal('remaining', 10, 2)->default(0)->after('prepayment');    // 18000.00
            $table->string('payment_method')->nullable()->after('remaining');        // card
            $table->boolean('terms_accepted')->default(false)->after('payment_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'booking_number', 'location', 'prepayment',
                'remaining', 'payment_method', 'terms_accepted'
            ]);
        });
    }
};
