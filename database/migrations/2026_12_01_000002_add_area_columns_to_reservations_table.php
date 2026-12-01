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
        if (Schema::hasTable('reservations')) {
            Schema::table('reservations', function (Blueprint $table) {
                if (! Schema::hasColumn('reservations', 'reservation_area_id')) {
                    $table->foreignId('reservation_area_id')
                        ->nullable()
                        ->after('guests')
                        ->constrained('reservation_areas')
                        ->nullOnDelete();
                }

                if (! Schema::hasColumn('reservations', 'area_name')) {
                    $table->string('area_name')
                        ->nullable()
                        ->after('reservation_area_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('reservations')) {
            Schema::table('reservations', function (Blueprint $table) {
                if (Schema::hasColumn('reservations', 'reservation_area_id')) {
                    $table->dropConstrainedForeignId('reservation_area_id');
                }

                if (Schema::hasColumn('reservations', 'area_name')) {
                    $table->dropColumn('area_name');
                }
            });
        }
    }
};
