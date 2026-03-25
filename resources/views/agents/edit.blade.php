@extends('layouts.app')

@section('content')
    <h3 class="text-primary">Modifier Agent</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('agents.update', $agent->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $agent->nom) }}" required>
        </div>

        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $agent->prenom) }}" required>
        </div>

        <div class="mb-3">
            <label>Date de naissance</label>
            <input type="date" name="date_naissance" class="form-control" value="{{ old('date_naissance', $agent->date_naissance?->format('Y-m-d')) }}" required>
        </div>

        <div class="mb-3">
            <label>Date d'embauche</label>
            <input type="date" name="date_embauche" class="form-control" value="{{ old('date_embauche', $agent->date_embauche?->format('Y-m-d')) }}" required>
        </div>

        <div class="mb-3">
            <label>Sexe</label>
            <select name="sexe" class="form-control" required>
                <option value="">-- Sélectionnez --</option>
                <option value="M" {{ old('sexe', $agent->sexe)=='M' ? 'selected' : '' }}>Masculin</option>
                <option value="F" {{ old('sexe', $agent->sexe)=='F' ? 'selected' : '' }}>Féminin</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Situation matrimoniale</label>
            <select name="situation_matrimoniale" class="form-control" required>
                <option value="">-- Sélectionnez --</option>
                @foreach(['Célibataire','Marié(e)','Divorcé(e)','Veuf/Veuve'] as $status)
                    <option value="{{ $status }}" {{ old('situation_matrimoniale', $agent->situation_matrimoniale) == $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Fonction</label>
            <input type="text" name="fonction" class="form-control" value="{{ old('fonction', $agent->fonction) }}" required>
        </div>

        <div class="mb-3">
            <label>Service</label>
            <select name="service_id" class="form-control" required>
                <option value="">-- Sélectionnez un service --</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" {{ old('service_id', $agent->service_id)==$service->id ? 'selected' : '' }}>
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
                    <option value="{{ $indice->id }}" {{ old('indice_id', $agent->indice_id)==$indice->id ? 'selected' : '' }}>
                        {{ $indice->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
@endsection
