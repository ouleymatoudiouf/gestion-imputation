@extends('layouts.app')

@section('content')
    <h3 class="text-primary">Liste des Agents</h3>

    <a href="{{ route('agents.create') }}" class="btn btn-info mb-3">Ajouter un Agent</a>

    <table class="table table-bordered table-striped">
        <thead class="bg-primary text-white">
        <tr>
            <th>Matricule</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Situation Matrimoniale</th>
            <th>Épouses</th>
            <th>Enfants</th>
            <th>Fonction</th>
            <th>Service</th>
            <th>Indice</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($agents as $agent)
            <tr>
                <td>{{ $agent->matricule }}</td>
                <td>{{ $agent->nom }}</td>
                <td>{{ $agent->prenom }}</td>

                <!-- Situation matrimoniale avec badge -->
                <td>
                    @php
                        $status = $agent->situation_matrimoniale ?? 'Célibataire';
                        $colors = [
                            'Marié(e)' => 'success',
                            'Veuf/Veuve' => 'warning',
                            'Divorcé(e)' => 'primary',
                            'Célibataire' => 'secondary'
                        ];
                    @endphp
                    <span class="badge bg-{{ $colors[$status] ?? 'secondary' }}">
                            {{ $status }}
                        </span>
                </td>

                <!-- Nombre d'épouses -->
                <td>
                    @if($agent->sexe === 'M')
                        {{ $agent->epouses->count() }}
                        @if($agent->epouses->count() >= 4)
                            <span class="text-danger" title="Maximum 4 épouses atteint">⚠️</span>
                        @endif
                    @else
                        -
                    @endif
                </td>

                <!-- Nombre d'enfants -->
                <td>{{ $agent->enfants->count() }}</td>

                <!-- Fonction maintenant juste un champ -->
                <td>{{ $agent->fonction ?? 'Aucune fonction' }}</td>

                <td>{{ $agent->service ? $agent->service->nom : 'Aucun service' }}</td>
                <td>{{ $agent->indice ? $agent->indice->nom : 'Aucun indice' }}</td>

                <!-- Actions -->
                <td class="d-flex flex-wrap gap-1">
                    <a href="{{ route('agents.edit', $agent->id) }}" class="btn btn-warning btn-sm">Modifier</a>

                    <form action="{{ route('agents.destroy', $agent->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                    </form>

                    @if(
                        in_array($agent->situation_matrimoniale, ['Marié(e)','Divorcé(e)','Veuf/Veuve']) ||
                        ($agent->sexe === 'M' && $agent->epouses->count() < 4)
                    )
                        <a href="{{ route('agents.family.create', $agent->id) }}" class="btn btn-info btn-sm">
                            Gérer Famille
                        </a>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
