<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up(): void {
Schema::create('imputations', function (Blueprint $table) {
$table->id();
$table->string('numero_imputation')->unique();
$table->unsignedBigInteger('agent_id');
$table->unsignedBigInteger('type_imputation_id');
$table->string('malade_nom');
$table->string('degre_parente');
$table->timestamps();

$table->foreign('agent_id')->references('id')->on('agents')->cascadeOnDelete();
$table->foreign('type_imputation_id')->references('id')->on('type_imputations')->cascadeOnDelete();
});
}

public function down(): void {
Schema::table('imputations', function (Blueprint $table) {
$table->dropForeign(['agent_id']);
$table->dropForeign(['type_imputation_id']);
});
Schema::dropIfExists('imputations');
}
};
