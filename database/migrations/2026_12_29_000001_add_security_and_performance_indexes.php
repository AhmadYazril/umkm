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
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'admin_auth_token_version')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->unsignedInteger('admin_auth_token_version')->default(0)->after('role');
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table): void {
                $existing = collect(Schema::getIndexes('orders'))->pluck('name')->all();

                if (! in_array('orders_status_created_at_index', $existing, true)) {
                    $table->index(['status', 'created_at'], 'orders_status_created_at_index');
                }
                if (! in_array('orders_payment_status_index', $existing, true)) {
                    $table->index('payment_status', 'orders_payment_status_index');
                }
                if (! in_array('orders_created_at_index', $existing, true)) {
                    $table->index('created_at', 'orders_created_at_index');
                }
                if (Schema::hasColumn('orders', 'order_channel') && ! in_array('orders_channel_status_created_index', $existing, true)) {
                    $table->index(['order_channel', 'status', 'created_at'], 'orders_channel_status_created_index');
                }
            });
        }

        if (Schema::hasTable('reservations')) {
            Schema::table('reservations', function (Blueprint $table): void {
                $existing = collect(Schema::getIndexes('reservations'))->pluck('name')->all();

                if (Schema::hasColumn('reservations', 'status') && ! in_array('reservations_status_index', $existing, true)) {
                    $table->index('status', 'reservations_status_index');
                }
                if (Schema::hasColumn('reservations', 'date') && ! in_array('reservations_date_index', $existing, true)) {
                    $table->index('date', 'reservations_date_index');
                }
                if (! in_array('reservations_created_at_index', $existing, true)) {
                    $table->index('created_at', 'reservations_created_at_index');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'admin_auth_token_version')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropColumn('admin_auth_token_version');
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table): void {
                foreach ([
                    'orders_status_created_at_index',
                    'orders_payment_status_index',
                    'orders_created_at_index',
                    'orders_channel_status_created_index',
                ] as $indexName) {
                    if (collect(Schema::getIndexes('orders'))->pluck('name')->contains($indexName)) {
                        $table->dropIndex($indexName);
                    }
                }
            });
        }

        if (Schema::hasTable('reservations')) {
            Schema::table('reservations', function (Blueprint $table): void {
                foreach ([
                    'reservations_status_index',
                    'reservations_date_index',
                    'reservations_created_at_index',
                ] as $indexName) {
                    if (collect(Schema::getIndexes('reservations'))->pluck('name')->contains($indexName)) {
                        $table->dropIndex($indexName);
                    }
                }
            });
        }
    }
};
