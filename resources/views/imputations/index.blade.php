@extends('layouts.app')

@section('content')
    <h3>Liste des Imputations</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('imputations.create') }}" class="btn btn-primary mb-3">Nouvelle Imputation</a>

    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Numéro</th>
            <th>Agent</th>
            <th>Malade</th>
            <th>Degré de parenté</th>
            <th>Type</th>
            <th>Service</th> <!-- Service réel de l’agent -->
            <th>Compte</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($imputations as $imp)
            <tr>
                <td>{{ $imp->numero_imputation }}</td>
                <td>{{ $imp->agent->prenom }} {{ $imp->agent->nom }}</td>
                <td>{{ $imp->malade_nom }}</td>
                <td>{{ $imp->degre_parente }}</td>
                <td>{{ $imp->type->libelle }}</td>
                <td>{{ $imp->agent->service->nom ?? '' }}</td> <!-- <--- ici on récupère le service de l'agent -->
                <td>{{ $imp->type->compte }}</td>
                <td>
                    <a href="{{ route('imputations.pdf', $imp->id) }}" class="btn btn-sm btn-danger">PDF</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
