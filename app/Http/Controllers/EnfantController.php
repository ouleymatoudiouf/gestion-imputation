<?php

namespace App\Http\Controllers;

use App\Models\Enfant;
use App\Models\Agent;
use Illuminate\Http\Request;

class EnfantController extends Controller
{
    public function create()
    {
        $agents = Agent::all();
        return view('enfants.create', compact('agents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'agent_id'=>'required',
            'nom'=>'required',
            'prenom'=>'required'
        ]);

        Enfant::create($request->all());

        return back()->with('success','Enfant ajouté');
    }
}
