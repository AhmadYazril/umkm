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
        if (! Schema::hasTable('reservation_event_packages')) {
            Schema::create('reservation_event_packages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')
                    ->nullable()
                    ->constrained('reservation_event_categories')
                    ->nullOnDelete();
                $table->string('code', 20)->nullable();
                $table->string('name', 150);
                $table->unsignedInteger('price')->default(0);
                $table->string('price_label', 50)->nullable();
                $table->string('badge', 60)->nullable();
                $table->text('description')->nullable();
                $table->json('highlights')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });

            $now = now();
            DB::table('reservation_event_packages')->insert([
                [
                    'category_id' => null,
                    'code' => 'A',
                    'name' => 'Paket Dekorasi A',
                    'price' => 35000,
                    'price_label' => '35K',
                    'badge' => 'Essential',
                    'description' => 'Dekorasi meja, lilin, dipinjami korek, lettering ucapan',
                    'highlights' => json_encode(['Dekorasi Meja', 'Lilin & Korek', 'Lettering Ucapan']),
                    'is_active' => true,
                    'sort_order' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'category_id' => null,
                    'code' => 'B',
                    'name' => 'Paket Dekorasi B',
                    'price' => 60000,
                    'price_label' => '60K',
                    'badge' => 'Populer',
                    'description' => 'Paket 35K + cheesecake slice 1',
                    'highlights' => json_encode(['Semua Paket 35K', '+ 1 Cheesecake Slice']),
                    'is_active' => true,
                    'sort_order' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'category_id' => null,
                    'code' => 'C',
                    'name' => 'Paket Dekorasi C',
                    'price' => 100000,
                    'price_label' => '100K',
                    'badge' => 'Best Value',
                    'description' => 'Paket 35K + 1 whole cheesecake diameter 10cm + 1 minuman nucomu coffee',
                    'highlights' => json_encode(['Semua Paket 35K', '+ 1 Whole Cheesecake Ø 10cm', '+ 1 Minuman Nucomu Coffee']),
                    'is_active' => true,
                    'sort_order' => 3,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservation_event_packages');
    }
};
