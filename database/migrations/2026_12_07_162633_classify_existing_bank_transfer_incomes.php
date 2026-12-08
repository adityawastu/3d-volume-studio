<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('incomes')
            ->where('source', 'manual')
            ->whereNull('external_order_no')
            ->whereRaw('LOWER(TRIM(payment_method)) IN (?, ?)', ['transfer', 'transfer bank'])
            ->update(['source' => 'transfer_bank']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('incomes')
            ->where('source', 'transfer_bank')
            ->whereNull('external_order_no')
            ->update(['source' => 'manual']);
    }
};
