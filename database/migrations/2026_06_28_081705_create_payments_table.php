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
                Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade'); // Relasi Bookings -> Payments [cite: 15]
                $table->enum('payment_method', ['Cash', 'Transfer', 'QRIS', 'E-Wallet']); // Fitur QR Code [cite: 5]
                $table->string('payment_reference')->nullable();
                $table->dateTime('payment_date');
                $table->decimal('amount', 10, 2);
                $table->enum('payment_status', ['Pending', 'Paid', 'Failed', 'Refund']);
                $table->string('payment_proof')->nullable();
                $table->foreignId('verified_by')->nullable()->constrained('users'); // Di-verifikasi oleh Admin/Petugas 
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
