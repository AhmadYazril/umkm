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
        if (! Schema::hasTable('reservation_areas')) {
            Schema::create('reservation_areas', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('description')->nullable();
                $table->unsignedInteger('max_guests')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });

            // Isi awal dari area yang sudah ada di kode (standalone_index.html & FacilitySeeder).
            // Batas kapasitas maksimal tamu (max_guests) dibiarkan kosong (null = tanpa batas)
            // karena tidak ada angka kapasitas yang ditetapkan di kode lama.
            $now = now();
            DB::table('reservation_areas')->insert([
                [
                    'name' => 'Indoor (AC & Working Space)',
                    'description' => 'Area dalam ruangan ber-AC dengan stopkontak dan Wi-Fi.',
                    'max_guests' => null,
                    'is_active' => true,
                    'sort_order' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Outdoor (Smoking Area & Garden)',
                    'description' => 'Area terbuka garden yang asri dan smoking area.',
                    'max_guests' => null,
                    'is_active' => true,
                    'sort_order' => 2,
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
        Schema::dropIfExists('reservation_areas');
    }
};
