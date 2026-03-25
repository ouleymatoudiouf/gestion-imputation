@extends('layouts.app')

@section('content')
    <h3>Ajouter un Agent</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('agents.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required>
        </div>

        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" required>
        </div>

        <div class="mb-3">
            <label>Date de naissance</label>
            <input type="date" name="date_naissance" class="form-control" value="{{ old('date_naissance') }}" required>
        </div>

        <div class="mb-3">
            <label>Date d'embauche</label>
            <input type="date" name="date_embauche" class="form-control" value="{{ old('date_embauche') }}" required>
        </div>

        <div class="mb-3">
            <label>Sexe</label>
            <select name="sexe" class="form-control" required>
                <option value="">-- Sélectionnez --</option>
                <option value="M" {{ old('sexe')=='M' ? 'selected' : '' }}>M</option>
                <option value="F" {{ old('sexe')=='F' ? 'selected' : '' }}>F</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Situation matrimoniale</label>
            <select name="situation_matrimoniale" class="form-control" required>
                <option value="">-- Sélectionnez --</option>
                <option value="Célibataire" {{ old('situation_matrimoniale')=='Célibataire' ? 'selected' : '' }}>Célibataire</option>
                <option value="Marié(e)" {{ old('situation_matrimoniale')=='Marié(e)' ? 'selected' : '' }}>Marié(e)</option>
                <option value="Divorcé(e)" {{ old('situation_matrimoniale')=='Divorcé(e)' ? 'selected' : '' }}>Divorcé(e)</option>
                <option value="Veuf/Veuve" {{ old('situation_matrimoniale')=='Veuf/Veuve' ? 'selected' : '' }}>Veuf/Veuve</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Fonction</label>
            <input type="text" name="fonction" class="form-control" value="{{ old('fonction') }}" required>
        </div>

        <div class="mb-3">
            <label>Service</label>
            <select name="service_id" class="form-control" required>
                <option value="">-- Sélectionnez un service --</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" {{ old('service_id')==$service->id ? 'selected' : '' }}>
                        {{ $service->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Indice</label>
            <select name="indice_id" class="form-control">
                <option value="">-- Aucun indice --</option>
                @foreach($indices as $indice)
                    <option value="{{ $indice->id }}" {{ old('indice_id')==$indice->id ? 'selected' : '' }}>
                        {{ $indice->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('agents.index') }}" class="btn btn-secondary">Retour</a>
    </form>
@endsection
