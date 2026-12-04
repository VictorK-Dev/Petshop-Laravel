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
        Schema::create('pet', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('species');
            $table->string('race');
            $table->string('size');
            $table->integer('age');
            $table->string('sex');
            $table->float('weight',2)->default(0.00);
            $table->string('observations')->default('Não possui Observações.');
            $table->boolean('is_deleted')->default(false);
            $table->foreignId('client_id')->nullable()->index()->constrained('client') ;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pet');
    }
};
