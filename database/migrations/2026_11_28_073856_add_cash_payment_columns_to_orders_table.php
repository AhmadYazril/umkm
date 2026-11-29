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
        Schema::table('orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('orders', 'cash_received')) {
                $table->unsignedInteger('cash_received')->nullable()->after('payment_status');
            }
            if (! Schema::hasColumn('orders', 'change_amount')) {
                $table->unsignedInteger('change_amount')->nullable()->after('cash_received');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            if (Schema::hasColumn('orders', 'change_amount')) {
                $table->dropColumn('change_amount');
            }
            if (Schema::hasColumn('orders', 'cash_received')) {
                $table->dropColumn('cash_received');
            }
        });
    }
};
