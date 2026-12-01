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
        if (! Schema::hasTable('reservation_event_categories')) {
            Schema::create('reservation_event_categories', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('name', 100);
                $table->string('title', 150);
                $table->string('subtitle', 255)->nullable();
                $table->text('description')->nullable();
                $table->string('icon', 60)->default('celebration');
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });

            $now = now();
            DB::table('reservation_event_categories')->insert([
                [
                    'slug' => 'bridal',
                    'name' => 'Bridal',
                    'title' => 'Paket Acara Bridal',
                    'subtitle' => 'Bridal Shower & Intimate Party',
                    'description' => 'Momen manis bersama sahabat menjelang hari bahagia. Tersedia opsi penataan meja khusus, lilin perayaan, serta sajian personal hangat.',
                    'icon' => 'favorite',
                    'is_active' => true,
                    'sort_order' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'slug' => 'birthday',
                    'name' => 'Birthday',
                    'title' => 'Paket Acara Birthday',
                    'subtitle' => 'Birthday Celebration & Treats',
                    'description' => 'Perayaan ulang tahun intim dan berkesan di Nucomu. Tersedia penataan meja perayaan, lilin kejutan, hingga sajian cake artisanal spesial.',
                    'icon' => 'cake',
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
        Schema::dropIfExists('reservation_event_categories');
    }
};
