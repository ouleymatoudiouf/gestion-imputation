<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Service;
use App\Models\Indice;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    // Affichage de la liste des agents
    public function index()
    {
        // Chargement des relations service et indice pour chaque agent
        $agents = Agent::with(['service', 'indice'])->get();
        return view('agents.index', compact('agents'));
    }

    // Formulaire de création
    public function create()
    {
        $services = Service::all();  // tous les services
        $indices = Indice::all();    // tous les indices
        return view('agents.create', compact('services', 'indices'));
    }

    // Enregistrement d'un nouvel agent
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'date_embauche' => 'required|date',
            'sexe' => 'required|in:M,F',
            'situation_matrimoniale' => 'required|string',
            'fonction' => 'required|string|max:255',
            'service_id' => 'required|exists:services,id',
            'indice_id' => 'required|exists:indices,id',
        ]);

        // Génération automatique du matricule
        $matricule = 'AG' . strtoupper(substr($request->nom, 0, 2)) .
            strtoupper(substr($request->prenom, 0, 2)) .
            rand(100, 999);

        // Création de l'agent
        $agent = Agent::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'date_naissance' => $request->date_naissance,
            'date_embauche' => $request->date_embauche,
            'sexe' => $request->sexe,
            'situation_matrimoniale' => $request->situation_matrimoniale,
            'fonction' => $request->fonction,
            'service_id' => $request->service_id,
            'indice_id' => $request->indice_id,
            'matricule' => $matricule,
        ]);

        return redirect()->route('agents.family.create', $agent->id)
            ->with('success', 'Agent créé avec succès. Vous pouvez maintenant ajouter sa famille.');
    }

    // Formulaire d'édition d'un agent
    public function edit(Agent $agent)
    {
        $services = Service::all();
        $indices = Indice::all();
        return view('agents.edit', compact('agent', 'services', 'indices'));
    }

    // Mise à jour d'un agent
    public function update(Request $request, Agent $agent)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'date_embauche' => 'required|date',
            'sexe' => 'required|in:M,F',
            'situation_matrimoniale' => 'required|string',
            'fonction' => 'required|string|max:255',
            'service_id' => 'required|exists:services,id',
            'indice_id' => 'required|exists:indices,id',
        ]);

        $agent->update($request->only([
            'nom', 'prenom', 'date_naissance', 'date_embauche',
            'sexe', 'situation_matrimoniale', 'fonction',
            'service_id', 'indice_id'
        ]));

        return redirect()->route('agents.index')
            ->with('success', 'Agent mis à jour avec succès.');
    }

    // Suppression d'un agent
    public function destroy(Agent $agent)
    {
        $agent->delete();

        return redirect()->route('agents.index')
            ->with('success', 'Agent supprimé avec succès.');
    }

    // Formulaire pour ajouter la famille
    public function createFamily(Agent $agent)
    {
        return view('agents.family', compact('agent'));
    }

    // Enregistrement de la famille
    public function storeFamily(Request $request, Agent $agent)
    {
        // Ajouter les épouses si agent masculin
        if ($agent->sexe === 'M' && $request->has('epouses')) {
            foreach ($request->epouses as $e) {
                if (!empty($e['prenom']) && !empty($e['nom'])) {
                    $agent->epouses()->create([
                        'prenom' => $e['prenom'],
                        'nom' => $e['nom'],
                    ]);
                }
            }
        }

        // Ajouter les enfants
        if ($request->has('enfants')) {
            foreach ($request->enfants as $e) {
                if (!empty($e['prenom']) && !empty($e['nom'])) {
                    $agent->enfants()->create([
                        'prenom' => $e['prenom'],
                        'nom' => $e['nom'],
                    ]);
                }
            }
        }

        return redirect()->route('agents.index')
            ->with('success', 'Famille ajoutée avec succès.');
    }
}
