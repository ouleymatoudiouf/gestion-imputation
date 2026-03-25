@extends('layouts.app')

@section('content')
    <h3>Nouvelle Imputation</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('imputations.store') }}">
        @csrf

        <!-- Sélection Agent -->
        <select id="agentSelect" name="agent_id" class="form-control mb-3" required>
            <option value="">Sélectionner Agent</option>
            @foreach($agents as $agent)
                <option value="{{ $agent->id }}">
                    {{ $agent->prenom }} {{ $agent->nom }}
                </option>
            @endforeach
        </select>

        <!-- Type Imputation -->
        <select name="type_imputation_id" class="form-control mb-3" required>
            <option value="">Sélectionner Type</option>
            @foreach($types as $type)
                @php
                    $service = is_string($type->service) ? json_decode($type->service) : $type->service;
                @endphp
                <option value="{{ $type->id }}">
                    Service {{ $service->nom ?? $type->service }} - Compte {{ $type->compte }}
                </option>
            @endforeach
        </select>

        <!-- Bénéficiaire -->
        <select id="beneficiaire" class="form-control mb-3" required>
            <option value="">Choisir bénéficiaire</option>
        </select>

        <!-- Champs cachés -->
        <input type="hidden" name="malade_nom" id="maladeNom" required>
        <input type="hidden" name="degre_parente" id="degreParente">

        <button type="submit" class="btn btn-success">Enregistrer</button>
    </form>

    <script>
        const agents = @json($agents);

        document.getElementById('agentSelect').addEventListener('change', function() {
            const agentId = this.value;
            const select = document.getElementById('beneficiaire');
            select.innerHTML = '<option value="">Choisir bénéficiaire</option>';

            const agent = agents.find(a => a.id == agentId);
            if (!agent) return;

            // ✅ Cas célibataire (pas de degré de parenté)
            if(agent.sexe === 'F' && agent.situation_matrimoniale === 'Célibataire') {
                select.innerHTML = `<option value="${agent.prenom} ${agent.nom}" selected>
                    ${agent.prenom} ${agent.nom}
                </option>`;

                document.getElementById('maladeNom').value = `${agent.prenom} ${agent.nom}`;
                document.getElementById('degreParente').value = '';

                return;
            }

            // ✅ Ajouter agent
            select.innerHTML += `<option value="Agent|${agent.prenom} ${agent.nom}">
                Agent - ${agent.prenom} ${agent.nom}
            </option>`;

            // ✅ Ajouter épouses si homme
            if(agent.sexe === 'M') {
                agent.epouses.forEach(e => {
                    select.innerHTML += `<option value="Epouse|${e.prenom} ${e.nom}">
                        Epouse - ${e.prenom} ${e.nom}
                    </option>`;
                });
            }

            // ✅ Ajouter enfants
            agent.enfants.forEach(e => {
                select.innerHTML += `<option value="Enfant|${e.prenom} ${e.nom}">
                    Enfant - ${e.prenom} ${e.nom}
                </option>`;
            });
        });

        // ✅ Gestion sélection bénéficiaire
        document.getElementById('beneficiaire').addEventListener('change', function() {
            if(this.value.includes('|')) {
                const [degre, nom] = this.value.split('|');
                document.getElementById('maladeNom').value = nom;
                document.getElementById('degreParente').value = degre;
            } else {
                document.getElementById('maladeNom').value = this.value;
                document.getElementById('degreParente').value = '';
            }
        });
    </script>
@endsection
