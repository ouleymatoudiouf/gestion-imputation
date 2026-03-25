<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique();
            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance');
            $table->date('date_embauche');
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->enum('sexe', ['M', 'F'])->nullable();
            $table->enum('situation_matrimoniale', ['Célibataire', 'Marié(e)', 'Divorcé(e)', 'Veuf/Veuve'])->nullable();

            // Colonnes FK
            $table->unsignedBigInteger('service_id')->nullable();
            $table->unsignedBigInteger('indice_id')->nullable();
            $table->unsignedBigInteger('fonction_id')->nullable();

            $table->timestamps();
        });

        // Clés étrangères
        Schema::table('agents', function (Blueprint $table) {
            $table->foreign('service_id')->references('id')->on('services')->cascadeOnDelete();
            $table->foreign('indice_id')->references('id')->on('indices')->cascadeOnDelete();
            $table->foreign('fonction_id')->references('id')->on('fonctions')->cascadeOnDelete();
        });
    }

    public function down(): void {
        Schema::table('agents', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropForeign(['indice_id']);
            $table->dropForeign(['fonction_id']);
        });
        Schema::dropIfExists('agents');
    }
};
