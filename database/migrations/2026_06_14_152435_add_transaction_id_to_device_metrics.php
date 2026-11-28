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
        Schema::table('device_metrics', function (Blueprint $table) {
        // Menambahkan ID transaksi. Kita buat nullable dulu agar tidak error dengan data lama
        $table->foreignId('service_transaction_id')->nullable()->after('customer_device_id')->constrained('service_transactions')->cascadeOnDelete();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('device_metrics', function (Blueprint $table) {
            //
        });
    }
};
