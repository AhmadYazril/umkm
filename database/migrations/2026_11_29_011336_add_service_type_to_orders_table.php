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
        Schema::table('orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('orders', 'service_type')) {
                $table->string('service_type', 20)->nullable()->default('dine_in')->after('order_channel');
            }
        });

        if (Schema::hasColumn('orders', 'service_type')) {
            DB::table('orders')
                ->where(function ($q): void {
                    $q->whereNull('order_channel')
                        ->orWhere('order_channel', 'direct');
                })
                ->whereNull('service_type')
                ->update(['service_type' => 'dine_in']);

            DB::table('orders')
                ->where('order_channel', 'zendo')
                ->update(['service_type' => null]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            if (Schema::hasColumn('orders', 'service_type')) {
                $table->dropColumn('service_type');
            }
        });
    }
};
