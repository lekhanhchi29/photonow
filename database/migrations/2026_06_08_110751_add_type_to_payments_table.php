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
        Schema::table('payments', function (Blueprint $table) {
            $table->integer('type')->comment('1: Cọc 30%, 2: Thanh toán 70%')->after('amount');
            $table->bigInteger('payos_order_code')->nullable()->after('transaction_id');
            $table->text('checkout_url')->nullable()->after('payos_order_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['type', 'payos_order_code', 'checkout_url']);
        });
    }
};
