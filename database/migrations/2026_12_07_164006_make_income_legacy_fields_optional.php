<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('incomes', function (Blueprint $table) {
            $table->string('reference_no')->nullable()->change();
            $table->decimal('gross_amount', 15, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('incomes')->whereNull('reference_no')->orWhereNull('gross_amount')->exists()) {
            throw new RuntimeException('Cannot restore required legacy fields while incomes without those fields exist.');
        }

        Schema::table('incomes', function (Blueprint $table) {
            $table->string('reference_no')->nullable(false)->change();
            $table->decimal('gross_amount', 15, 2)->nullable(false)->default(0)->change();
        });
    }
};
