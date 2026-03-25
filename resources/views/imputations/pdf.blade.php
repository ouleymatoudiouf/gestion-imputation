<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 0; padding: 0; }
        .header { width: 100%; text-align: center; margin-bottom: 20px; }
        .logo { height: 100px; margin-bottom: 10px; }
        .main-title { font-size: 16px; font-weight: bold; }
        .subtitle { font-size: 13px; font-weight: bold; }
        .center { text-align: center; }
        .right { text-align: right; }
        .left { text-align: left; margin-bottom: 10px; }
        .line { margin-top: 10px; }
        .budget-info { font-size: 13px; margin-bottom: 20px; }
        .underline { text-decoration: underline; }
    </style>
</head>
<body>

<!-- En-tête -->
<div class="header">
    <div class="main-title">REPUBLIQUE DU SENEGAL</div>
    <img src="{{ public_path('images/logomairie.png') }}" alt="Logo Mairie de Dakar" class="logo">

    <div class="left">
        <div class="subtitle">VILLE DE DAKAR</div>
        <div class="subtitle">Direction des Ressources Humaines</div>
        <div style="margin-top:8px; font-weight:600;" class="underline">
            Gestion : {{ $imputation->gestion ?? now()->year }}
        </div>
    </div>
</div>

<!-- Titre principal -->
<div class="center subtitle underline">IMPUTATION BUDGETAIRE</div>

<!-- Service et Compte -->
<div class="center budget-info">
    SERVICE : <strong>509</strong> - COMPTE : <strong>{{ $imputation->type->libelle === 'Externe' ? '656' : '657' }}</strong>
</div>

<!-- Partie budget -->
<div class="center budget-info">
    Part à la charge du budget : <strong>4/5</strong> <br>
    Part à la charge de l’intéressé(e) : <strong>1/5</strong>
</div>

<!-- Partie administrative -->
<div class="center subtitle">PARTIE ADMINISTRATIVE</div>
<div class="center subtitle">DU BILLET DE CONSULTATION DE SOINS EXTERNES</div>

<br>

<div class="line"><strong>PRENOM ET NOM DU MALADE :</strong> {{ $imputation->malade_nom }}</div>
<div class="line"><strong>DEGRE DE PARENTE :</strong> {{ $imputation->degre_parente }}</div>

<br>

<div class="line"><strong>PRENOM ET NOM DU CHEF DE FAMILLE :</strong> {{ $imputation->agent->prenom }} {{ $imputation->agent->nom }}</div>
<div class="line"><strong>FONCTION :</strong> {{ $imputation->agent->fonction }}</div>
<div class="line"><strong>INDICE :</strong> {{ $imputation->agent->indice->nom ?? '' }}</div>
<div class="line"><strong>SERVICE :</strong> {{ $imputation->agent->service->nom ?? '' }}</div>
<div class="line"><strong>NUMERO DE MATRICULE DE SOLDE :</strong> {{ $imputation->agent->matricule }}</div>

<br><br>

<div class="right">Dakar, le {{ $dateDuJour ?? \Carbon\Carbon::now()->format('d/m/Y') }}</div>

<br><br>
<div><em>N.B : Cet acte n’est valable que pour le mois en cours</em></div>

<br><br>
<div class="right">P/le Directeur P.O</div>

</body>
</html>
