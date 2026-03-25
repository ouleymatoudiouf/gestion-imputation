@extends('layouts.app')

@section('content')
    <h3>Ajouter la famille pour {{ $agent->prenom }} {{ $agent->nom }}</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('agents.family.store', $agent->id) }}" method="POST">
        @csrf

        {{-- Épouses uniquement si homme --}}
        @if(!empty($agent->sexe) && $agent->sexe === 'M')
            <h5>Épouses (max 4)</h5>
            <div id="epouses-container">
                <div class="mb-2">
                    <input type="text" name="epouses[0][prenom]" placeholder="Prénom épouse" class="form-control mb-1">
                    <input type="text" name="epouses[0][nom]" placeholder="Nom épouse" class="form-control mb-1">
                </div>
            </div>
            <button type="button" id="add-epouse" class="btn btn-sm btn-info mb-3">+ Ajouter une épouse</button>
        @endif

        {{-- Enfants --}}
        <h5>Enfants</h5>
        <div id="enfants-container">
            <div class="mb-2">
                <input type="text" name="enfants[0][prenom]" placeholder="Prénom enfant" class="form-control mb-1">
                <input type="text" name="enfants[0][nom]" placeholder="Nom enfant" class="form-control mb-1">
            </div>
        </div>
        <button type="button" id="add-enfant" class="btn btn-sm btn-info mb-3">+ Ajouter un enfant</button>

        <button type="submit" class="btn btn-success">Enregistrer la famille</button>
        <a href="{{ route('agents.index') }}" class="btn btn-secondary">Retour</a>
    </form>

    <script>
        // Épouses
        const addEpouseBtn = document.getElementById('add-epouse');
        let epouseIndex = 1; // déjà 1 champ affiché
        if(addEpouseBtn){
            const epousesContainer = document.getElementById('epouses-container');
            addEpouseBtn.addEventListener('click', function() {
                if(epouseIndex >= 4) {
                    addEpouseBtn.disabled = true;
                    return;
                }
                epousesContainer.insertAdjacentHTML('beforeend', `
                <div class="mb-2">
                    <input type="text" name="epouses[${epouseIndex}][prenom]" placeholder="Prénom épouse" class="form-control mb-1">
                    <input type="text" name="epouses[${epouseIndex}][nom]" placeholder="Nom épouse" class="form-control mb-1">
                </div>
            `);
                epouseIndex++;
                if(epouseIndex >= 4) addEpouseBtn.disabled = true;
            });
        }

        // Enfants
        const addEnfantBtn = document.getElementById('add-enfant');
        let enfantIndex = 1;
        addEnfantBtn.addEventListener('click', function() {
            const enfantsContainer = document.getElementById('enfants-container');
            enfantsContainer.insertAdjacentHTML('beforeend', `
            <div class="mb-2">
                <input type="text" name="enfants[${enfantIndex}][prenom]" placeholder="Prénom enfant" class="form-control mb-1">
                <input type="text" name="enfants[${enfantIndex}][nom]" placeholder="Nom enfant" class="form-control mb-1">
            </div>
        `);
            enfantIndex++;
        });
    </script>
@endsection
