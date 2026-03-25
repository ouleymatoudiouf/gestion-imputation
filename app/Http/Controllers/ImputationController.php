<?php

namespace App\Http\Controllers;

use App\Models\Imputation;
use App\Models\Agent;
use App\Models\TypeImputation;
use Illuminate\Http\Request;
use PDF;
use Carbon\Carbon;

class ImputationController extends Controller
{
    // Liste des imputations
    public function index()
    {
        // Chargement des relations agent + type + service + compte
        $imputations = Imputation::with([
            'agent',
            'type.service',
            'type.compte'
        ])->latest()->get();

        return view('imputations.index', compact('imputations'));
    }

    // Formulaire de création
    public function create()
    {
        $agents = Agent::with('epouses', 'enfants')->get();

        // ✅ Correction ici (ajout de compte)
        $types = TypeImputation::with([
            'service',
            'compte'
        ])->get();

        return view('imputations.create', compact('agents', 'types'));
    }

    // Enregistrement d'une imputation
    public function store(Request $request)
    {
        $request->validate([
            'agent_id' => 'required|exists:agents,id',
            'type_imputation_id' => 'required|exists:type_imputations,id',
            'malade_nom' => 'required|string',
            'degre_parente' => 'required|string',
        ]);

        $agent = Agent::with('epouses')->findOrFail($request->agent_id);

        // Vérification nombre d'épouses si l'agent est masculin
        if ($agent->sexe === 'M' && $request->degre_parente === 'Epouse') {
            if ($agent->epouses->count() >= 4) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors([
                        'epouses' => 'Un agent masculin ne peut pas avoir plus de 4 épouses.'
                    ]);
            }
        }

        // Génération automatique du numéro d'imputation
        $numero = 'IMPU-' . now()->format('YmdHis') . rand(10, 99);

        Imputation::create([
            'agent_id' => $request->agent_id,
            'type_imputation_id' => $request->type_imputation_id,
            'malade_nom' => $request->malade_nom,
            'degre_parente' => $request->degre_parente,
            'numero_imputation' => $numero,
        ]);

        return redirect()->route('imputations.index')
            ->with('success', 'Imputation enregistrée avec succès.');
    }

    // Générer PDF
    public function pdf(Imputation $imputation)
    {
        // ✅ Ajout de compte ici aussi
        $imputation->load([
            'agent.indice',
            'agent.service',
            'type.service',
            'type.compte'
        ]);

        $dateDuJour = Carbon::now()->format('d/m/Y');

        $pdf = PDF::loadView('imputations.pdf', compact('imputation', 'dateDuJour'));

        return $pdf->download('imputation_' . $imputation->numero_imputation . '.pdf');
    }
}
