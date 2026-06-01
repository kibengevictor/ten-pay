<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('gateway')->nullable()->after('provider');
            $table->string('gateway_transaction_id')->nullable()->index()->after('reference');
            $table->text('checkout_url')->nullable()->after('gateway_transaction_id');
            $table->json('gateway_payload')->nullable()->after('checkout_url');
            $table->timestamp('initiated_at')->nullable()->after('status');
            $table->timestamp('processed_at')->nullable()->after('paid_at');
        });

        Schema::table('receipts', function (Blueprint $table) {
            $table->unique('payment_id');
        });
    }

    public function down(): void
    {
        Schema::table('receipts', function (Blueprint $table) {
            $table->dropUnique(['payment_id']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'gateway',
                'gateway_transaction_id',
                'checkout_url',
                'gateway_payload',
                'initiated_at',
                'processed_at',
            ]);
        });
    }
};
