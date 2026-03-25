<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('indices', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); // ex: "Indice A", "Indice B"
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('indices');
    }
};
