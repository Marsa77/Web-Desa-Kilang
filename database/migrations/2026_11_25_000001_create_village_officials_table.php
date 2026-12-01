<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('village_officials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position');
            $table->string('category', 30)->default('lain');
            $table->string('period')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        if (DB::table('village_officials')->count() === 0) {
            DB::table('village_officials')->insert([
                [
                    'name' => 'WIRIYADI, S.Ap',
                    'position' => 'Kepala Desa',
                    'category' => 'kepala_desa',
                    'period' => null,
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Lalu Herianto',
                    'position' => 'Sekretaris Desa',
                    'category' => 'sekretaris',
                    'period' => null,
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('village_officials');
    }
};
