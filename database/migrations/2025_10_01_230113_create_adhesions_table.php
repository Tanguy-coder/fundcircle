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
        Schema::create('adhesions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membre_id')->constrained()->cascadeOnDelete();
            $table->foreignId('type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cycle_id')->constrained()->cascadeOnDelete();
            $table->decimal('budjet', 15, 2)->nullable();
            $table->decimal('mise', 15, 2)->nullable();
            $table->date('date_adhesion');
            $table->string('objectif')->nullable();
            $table->string('observaion')->nullable();
            $table->boolean('is_active')->default(true);
            $table->date('date_suspension')->nullable();
            $table->string('motif_suspension')->nullable();
            $table->decimal('totale_cotise', 15, 2)->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adhesions');
    }
};
