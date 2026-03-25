<?php

use App\Models\Agent;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\EpouseController;
use App\Http\Controllers\EnfantController;
use App\Http\Controllers\IndiceController;
use App\Http\Controllers\ImputationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Routes RESTful pour les ressources
Route::resource('agents', AgentController::class);
Route::resource('epouses', EpouseController::class);
Route::resource('enfants', EnfantController::class);
Route::resource('indices', IndiceController::class);
Route::resource('imputations', ImputationController::class);
Route::get('imputations/{imputation}/pdf', [ImputationController::class, 'pdf'])
    ->name('imputations.pdf');
Route::get('agents/{agent}/family/create', [AgentController::class, 'createFamily'])->name('agents.family.create');
Route::post('agents/{agent}/family', [AgentController::class, 'storeFamily'])->name('agents.family.store');
Route::get('/', function () {
    $totalAgents = Agent::count();
    $totalMaries = Agent::whereIn('situation_matrimoniale', ['Marié(e)', 'Veuf/Veuve', 'Divorcé(e)'])->count();
    $totalEnfants = \DB::table('enfants')->count();
    $totalEpouses = \DB::table('epouses')->count();

    return view('welcome', compact('totalAgents', 'totalMaries', 'totalEnfants', 'totalEpouses'));
});
