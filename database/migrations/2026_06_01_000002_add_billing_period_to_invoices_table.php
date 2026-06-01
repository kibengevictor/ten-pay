<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->date('billing_period')->nullable()->after('unit_id');
            $table->unique(['unit_id', 'billing_period']);
        });

        DB::table('invoices')
            ->select(['id', 'due_date'])
            ->orderBy('id')
            ->eachById(function (object $invoice): void {
                DB::table('invoices')
                    ->where('id', $invoice->id)
                    ->update(['billing_period' => substr((string) $invoice->due_date, 0, 7).'-01']);
            });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropUnique(['unit_id', 'billing_period']);
            $table->dropColumn('billing_period');
        });
    }
};
