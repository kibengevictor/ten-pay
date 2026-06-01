<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_rent_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('old_amount', 12, 2)->nullable();
            $table->decimal('new_amount', 12, 2);
            $table->string('reason')->nullable();
            $table->timestamp('effective_from');
            $table->timestamps();
        });

        $now = now();

        DB::table('units')
            ->select(['id', 'rent_amount'])
            ->orderBy('id')
            ->eachById(function (object $unit) use ($now): void {
                DB::table('unit_rent_rates')->insert([
                    'unit_id' => $unit->id,
                    'old_amount' => null,
                    'new_amount' => $unit->rent_amount,
                    'reason' => 'Initial recorded rent',
                    'effective_from' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_rent_rates');
    }
};
