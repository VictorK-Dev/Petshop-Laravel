<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agendamentos', function (Blueprint $table) {
            $table->string('status', 30)->default('agendado')->after('is_completed');
        });

        // Preserva os agendamentos que já estavam marcados como concluídos.
        DB::table('agendamentos')
            ->where('is_completed', true)
            ->update(['status' => 'concluido']);
    }

    public function down(): void
    {
        Schema::table('agendamentos', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
