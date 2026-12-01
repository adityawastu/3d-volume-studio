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
        // Update existing records to new 2-role system
        DB::table('users')->where('role', 'admin')->update(['role' => 'super_admin']);
        DB::table('users')->whereIn('role', ['operator', 'finance'])->update(['role' => 'admin']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('admin')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('admin')->change();
        });
    }
};
