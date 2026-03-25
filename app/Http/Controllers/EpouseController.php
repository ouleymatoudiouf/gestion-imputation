<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Epouse;
use Illuminate\Http\Request;

class EpouseController extends Controller
{
    // Formulaire de création d'une épouse
    public function create(Agent $agent)
    {
        return view('epouses.create', compact('agent'));
    }

    // Enregistrement
    public function store(Request $request, Agent $agent)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
        ]);

        // Vérifier si l'agent est masculin
        if($agent->sexe == 'M') {
            $nbEpouses = $agent->epouses()->count();
            if($nbEpouses >= 4) {
                return redirect()->back()->withErrors(['max_epouses' => 'Un agent masculin ne peut avoir que 4 épouses au maximum.']);
            }
        }

        // Créer l'épouse
        $agent->epouses()->create($request->all());

        return redirect()->route('agents.show', $agent->id)
            ->with('success', 'Épouse ajoutée avec succès.');
    }
}
