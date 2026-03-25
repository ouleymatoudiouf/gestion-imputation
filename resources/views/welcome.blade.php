@extends('layouts.app')

@section('content')
    <div class="container my-5">

        <!-- En-tête avec logo -->
        <div class="d-flex align-items-center mb-5">
            <img src="{{ asset('images/logomairie.png') }}" alt="Logo Mairie de Dakar" style="height:80px; margin-right:20px;">
            <h1 class="text-primary" style="font-weight:bold;">Système de Gestion Administrative</h1>
        </div>

        <!-- Carte résumé des statistiques -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card text-white bg-primary shadow">
                    <div class="card-body">
                        <h5 class="card-title">Agents</h5>
                        <p class="card-text fs-3">{{ $totalAgents ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning shadow">
                    <div class="card-body">
                        <h5 class="card-title">Mariés</h5>
                        <p class="card-text fs-3">{{ $totalMaries ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info shadow">
                    <div class="card-body">
                        <h5 class="card-title">Enfants</h5>
                        <p class="card-text fs-3">{{ $totalEnfants ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white" style="background-color:#FFD700; box-shadow:0 0 10px rgba(0,0,0,0.3);">
                    <div class="card-body">
                        <h5 class="card-title">Épouses</h5>
                        <p class="card-text fs-3">{{ $totalEpouses ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Boutons de navigation -->
        <div class="row g-4">
            <div class="col-md-3">
                <a href="{{ route('agents.index') }}" class="btn btn-primary btn-lg w-100 py-3">
                    Gestion des Agents
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('imputations.index') }}" class="btn btn-warning btn-lg w-100 py-3 text-white">
                    Imputations
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('agents.index') }}" class="btn btn-info btn-lg w-100 py-3 text-white">
                    Ajouter Famille
                </a>
            </div>
            <div class="col-md-3">
                <a href="#" class="btn" style="background-color:#FFD700; color:#000; font-weight:bold; padding:15px;">
                    Rapports & Statistiques
                </a>
            </div>
        </div>
    </div>

    <style>
        body {
            background-color: #E6F0FA; /* bleu clair en fond */
        }
        .card {
            border-radius: 12px;
        }
        .btn-lg {
            border-radius: 12px;
            font-weight: bold;
        }
    </style>
@endsection
