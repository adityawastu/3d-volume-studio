<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const LEGACY_COLUMNS = [
        'reference_no',
        'external_order_no',
        'order_date',
        'released_at',
        'customer_name',
        'description',
        'gross_amount',
        'payment_method',
        'shipping_service',
        'courier',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('income_legacy_details', function (Blueprint $table): void {
            $table->foreignId('income_id')->primary()->constrained('incomes')->cascadeOnDelete();
            $this->addLegacyColumns($table);
        });

        DB::table('income_legacy_details')->insertUsing(
            ['income_id', ...self::LEGACY_COLUMNS],
            DB::table('incomes')->select(['id', ...self::LEGACY_COLUMNS])->whereAny(self::LEGACY_COLUMNS, '!=', null),
        );

        Schema::table('incomes', function (Blueprint $table): void {
            $table->dropUnique(['reference_no']);
            $table->dropUnique(['source', 'external_order_no']);
            $table->dropColumn(self::LEGACY_COLUMNS);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incomes', function (Blueprint $table): void {
            $this->addLegacyColumns($table);
        });

        DB::table('income_legacy_details')->chunkById(500, function ($details): void {
            foreach ($details as $detail) {
                $values = (array) $detail;
                unset($values['income_id']);

                DB::table('incomes')->where('id', $detail->income_id)->update($values);
            }
        }, 'income_id');

        Schema::table('incomes', function (Blueprint $table): void {
            $table->unique('reference_no');
            $table->unique(['source', 'external_order_no']);
        });

        Schema::drop('income_legacy_details');
    }

    private function addLegacyColumns(Blueprint $table): void
    {
        $table->string('reference_no')->nullable();
        $table->string('external_order_no')->nullable();
        $table->date('order_date')->nullable();
        $table->date('released_at')->nullable();
        $table->string('customer_name')->nullable();
        $table->string('description')->nullable();
        $table->decimal('gross_amount', 15, 2)->nullable();
        $table->string('payment_method')->nullable();
        $table->string('shipping_service')->nullable();
        $table->string('courier')->nullable();
    }
};
