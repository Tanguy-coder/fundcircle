<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('membres', function (Blueprint $table) {
            // 1️⃣ Supprimer la clé étrangère
            $table->dropForeign(['tuteur']);

            // 2️⃣ Supprimer l'ancienne colonne
            $table->dropColumn('tuteur');
        });

        Schema::table('membres', function (Blueprint $table) {
            // 3️⃣ Recréer la colonne comme VARCHAR nullable
            $table->string('tuteur')->nullable()->after('beneficiaire');
        });
    }

    public function down(): void
    {
        Schema::table('membres', function (Blueprint $table) {
            // Pour revenir en arrière (optionnel)
            $table->dropColumn('tuteur');
            $table->foreignId('tuteur')->nullable()->constrained('membres')->nullOnDelete();
        });
    }
};
