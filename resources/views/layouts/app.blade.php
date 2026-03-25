<!DOCTYPE html>
<html>
<head>
    <title>Imputation Budgétaire - DRH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand text-white" href="/">IMPUTATION DRH</a>
    </div>
</nav>

<div class="container mt-4">

    <!-- Bouton Retour global -->
    <div class="mb-3">
        <button class="btn btn-secondary" onclick="window.history.back();">
            &larr; Retour
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>
