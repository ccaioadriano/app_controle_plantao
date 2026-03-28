<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('plantao_trocas')) {
            $trocas = DB::table('plantao_trocas')->get();

            foreach ($trocas as $troca) {
                DB::table('plantao_overrides')->insertOrIgnore([
                    'escala_id' => $troca->escala_id,
                    'data' => $troca->data_original,
                    'is_trabalho' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('plantao_overrides')->insertOrIgnore([
                    'escala_id' => $troca->escala_id,
                    'data' => $troca->data_nova,
                    'is_trabalho' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            Schema::dropIfExists('plantao_trocas');
        }
    }

    public function down(): void
    {
        // Data migration — não reversível automaticamente
    }
};
