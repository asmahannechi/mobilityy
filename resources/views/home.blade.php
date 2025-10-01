<!DOCTYPE html>
<html>
<head>
    <title>Mobilité App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Mobilité App</a>
            
            @auth
                <span class="navbar-text me-3">
                    Bonjour {{ auth()->user()->name }} ({{ auth()->user()->type }})
                </span>
                <a href="/dashboard" class="btn btn-light me-2">Dashboard</a>
                <form method="POST" action="/logout" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light">Déconnexion</button>
                </form>
            @else
                <a href="/login" class="btn btn-light">Connexion</a>
            @endauth
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Offres de Mobilité</h1>

        <h2>Dernières offres</h2>
        @if($offers->count() > 0)
            @foreach($offers as $offer)
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">{{ $offer->title }}</h5>
                        <p class="card-text">{{ $offer->company }} - {{ $offer->location }}</p>
                        <p class="card-text">{{ Str::limit($offer->description, 100) }}</p>
                        <a href="/offers/{{ $offer->id }}" class="btn btn-primary">Voir l'offre</a>
                    </div>
                </div>
            @endforeach
        @else
            <p>Aucune offre disponible pour le moment.</p>
        @endif
    </div>
</body>
</html>