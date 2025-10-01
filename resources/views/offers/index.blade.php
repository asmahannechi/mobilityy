@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offres de Mobilité</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #8B5FBF;
            --secondary: #6A4C93;
            --accent: #9D7FBF;
            --light-purple: #B8A1D9;
            --dark-purple: #4A2C7A;
            --light: #f8f9fa;
            --dark: #212529;
            --gradient: linear-gradient(135deg, #8B5FBF 0%, #6A4C93 50%, #4A2C7A 100%);
            --gradient-hover: linear-gradient(135deg, #9D7FBF 0%, #7B5DA3 50%, #5B3C8A 100%);
            --card-shadow: 0 10px 20px rgba(139, 95, 191, 0.15);
            --hover-shadow: 0 15px 30px rgba(139, 95, 191, 0.25);
            --pulse-shadow: 0 0 0 0 rgba(139, 95, 191, 0.7);
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fb 0%, #f0e6ff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            min-height: 100vh;
        }
        
        .page-header {
            background: var(--gradient);
            color: white;
            padding: 2.5rem 0;
            border-radius: 0 0 30px 30px;
            margin-bottom: 2.5rem;
            box-shadow: 0 10px 25px rgba(139, 95, 191, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
            animation: float 20s infinite linear;
        }
        
        @keyframes float {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-100px, -100px); }
        }
        
        .page-title {
            font-weight: 800;
            margin-bottom: 0;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
            position: relative;
            font-size: 2.5rem;
        }
        
        .btn-primary-custom {
            background: var(--gradient);
            border: none;
            border-radius: 50px;
            padding: 0.85rem 2rem;
            font-weight: 700;
            transition: all 0.4s ease;
            box-shadow: 0 6px 15px rgba(139, 95, 191, 0.4);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0%;
            height: 100%;
            background: var(--gradient-hover);
            transition: all 0.4s ease;
            z-index: -1;
        }
        
        .btn-primary-custom:hover::before {
            width: 100%;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 25px rgba(139, 95, 191, 0.6);
        }
        
        .offer-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 1.5rem;
            background: white;
            box-shadow: var(--card-shadow);
            height: 100%;
            position: relative;
        }
        
        .offer-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }
        
        .offer-card:hover::before {
            transform: scaleX(1);
        }
        
        .offer-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--hover-shadow);
        }
        
        .card-header-custom {
            background: var(--gradient);
            color: white;
            padding: 1.2rem 1.5rem;
            border-bottom: none;
            position: relative;
            overflow: hidden;
        }
        
        .card-header-custom::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(30deg);
            animation: shimmer 3s infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%) rotate(30deg); }
            100% { transform: translateX(200%) rotate(30deg); }
        }
        
        .card-title {
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--dark-purple);
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .card-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--gradient);
            border-radius: 2px;
        }
        
        .company-info {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            transition: transform 0.3s ease;
        }
        
        .offer-card:hover .company-info {
            transform: translateX(5px);
        }
        
        .company-icon {
            background: rgba(139, 95, 191, 0.1);
            color: var(--primary);
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            transition: all 0.3s ease;
        }
        
        .offer-card:hover .company-icon {
            background: rgba(139, 95, 191, 0.2);
            transform: scale(1.1) rotate(5deg);
        }
        
        .location-badge {
            background: rgba(139, 95, 191, 0.1);
            color: var(--primary);
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            margin-right: 10px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            border: 1px solid rgba(139, 95, 191, 0.2);
        }
        
        .offer-card:hover .location-badge {
            background: rgba(139, 95, 191, 0.15);
            transform: translateY(-2px);
        }
        
        .duration-badge {
            background: rgba(106, 76, 147, 0.1);
            color: var(--secondary);
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            border: 1px solid rgba(106, 76, 147, 0.2);
        }
        
        .offer-card:hover .duration-badge {
            background: rgba(106, 76, 147, 0.15);
            transform: translateY(-2px);
        }
        
        .card-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            transition: color 0.3s ease;
        }
        
        .offer-card:hover .card-description {
            color: #555;
        }
        
        .card-footer-custom {
            background: rgba(248, 249, 250, 0.8);
            border-top: 1px solid rgba(139, 95, 191, 0.1);
            padding: 1.2rem 1.5rem;
            backdrop-filter: blur(10px);
        }
        
        .btn-details {
            background: var(--gradient);
            color: white;
            border-radius: 50px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.4s ease;
            box-shadow: 0 4px 10px rgba(139, 95, 191, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-details::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-details:hover::before {
            left: 100%;
        }
        
        .btn-details:hover {
            background: var(--gradient-hover);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 15px rgba(139, 95, 191, 0.4);
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #FFD166 0%, #FFB347 100%);
            color: #212529;
            border-radius: 50px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(255, 193, 7, 0.3);
        }
        
        .btn-edit:hover {
            background: linear-gradient(135deg, #FFC847 0%, #FFA500 100%);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 15px rgba(255, 193, 7, 0.4);
        }
        
        .btn-delete {
            background: linear-gradient(135deg, #EF476F 0%, #D90429 100%);
            color: white;
            border-radius: 50px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(239, 71, 111, 0.3);
        }
        
        .btn-delete:hover {
            background: linear-gradient(135deg, #E83E5F 0%, #C1121F 100%);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 15px rgba(239, 71, 111, 0.4);
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
        }
        
        .empty-state::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient);
        }
        
        .empty-state i {
            font-size: 5rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
            display: inline-block;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .alert-custom {
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-left: 5px solid var(--primary);
            backdrop-filter: blur(10px);
        }
        
        .filter-section {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2.5rem;
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
        }
        
        .filter-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient);
        }
        
        .filter-title {
            font-weight: 700;
            margin-bottom: 1.2rem;
            color: var(--primary);
            display: flex;
            align-items: center;
        }
        
        .filter-title i {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-right: 10px;
        }
        
        .form-select, .form-control {
            border-radius: 12px;
            border: 1px solid rgba(139, 95, 191, 0.2);
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-select:focus, .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(139, 95, 191, 0.25);
        }
        
        .btn-outline-primary {
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 95, 191, 0.3);
        }
        
        .badge-new {
            background: rgba(255, 255, 255, 0.9);
            color: var(--primary);
            font-weight: 700;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }
        
        .badge-popular {
            background: linear-gradient(135deg, #FFD166 0%, #FFB347 100%);
            color: #212529;
            font-weight: 700;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .fade-in {
            animation: fadeIn 0.8s ease forwards;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .stagger-item {
            opacity: 0;
        }
        
        @media (max-width: 768px) {
            .page-header {
                border-radius: 0 0 20px 20px;
                padding: 2rem 0;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .btn-primary-custom {
                width: 100%;
                margin-top: 1rem;
            }
            
            .filter-section {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-column flex-md-row">
                <h1 class="page-title">Offres de Mobilité Internationale</h1>
                <div class="mt-3 mt-md-0">
                    @auth
                        @if(auth()->user()->isSchool())
                            <a href="{{ route('offers.create') }}" class="btn btn-primary-custom">
                                <i class="fas fa-plus me-2"></i>Publier une nouvelle offre
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Message de succès -->
        @if(session('success'))
            <div class="alert alert-success alert-custom mb-4 fade-in">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Section de filtres -->
        <div class="filter-section fade-in">
            <h5 class="filter-title"><i class="fas fa-filter me-2"></i>Filtrer les offres</h5>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="locationFilter" class="form-label">Localisation</label>
                    <select class="form-select" id="locationFilter">
                        <option value="">Toutes les localisations</option>
                        @foreach($offers->pluck('location')->unique() as $location)
                            <option value="{{ $location }}">{{ $location }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="durationFilter" class="form-label">Durée</label>
                    <select class="form-select" id="durationFilter">
                        <option value="">Toutes les durées</option>
                        @foreach($offers->pluck('duration')->unique() as $duration)
                            @if($duration)
                                <option value="{{ $duration }}">{{ $duration }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="companyFilter" class="form-label">Entreprise</label>
                    <select class="form-select" id="companyFilter">
                        <option value="">Toutes les entreprises</option>
                        @foreach($offers->pluck('company')->unique() as $company)
                            <option value="{{ $company }}">{{ $company }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3 d-flex align-items-end">
                    <button id="applyFilters" class="btn btn-outline-primary w-100">Appliquer les filtres</button>
                </div>
            </div>
        </div>

        <!-- Grille des offres -->
        @if($offers->count() > 0)
            <div class="row" id="offersContainer">
                @foreach($offers as $index => $offer)
                    @php
                        // Déterminer si l'offre est nouvelle (moins de 7 jours)
                        $isNew = $offer->created_at->diffInDays(now()) < 7;
                        // Déterminer si l'offre est populaire (plus de 5 vues ou candidatures)
                        $isPopular = $offer->views > 5 || $offer->applications_count > 5;
                        // Déterminer la catégorie basée sur le titre ou la description
                        $category = 'Général';
                        if (str_contains(strtolower($offer->title), 'développeur') || str_contains(strtolower($offer->title), 'informatique')) {
                            $category = 'Informatique / Tech';
                        } elseif (str_contains(strtolower($offer->title), 'marketing')) {
                            $category = 'Marketing / Communication';
                        } elseif (str_contains(strtolower($offer->title), 'data') || str_contains(strtolower($offer->title), 'analyse')) {
                            $category = 'Data / Analyse';
                        }
                        
                        // Icône selon la catégorie
                        $icons = [
                            'Informatique / Tech' => 'fas fa-laptop-code',
                            'Marketing / Communication' => 'fas fa-chart-line',
                            'Data / Analyse' => 'fas fa-database',
                            'Général' => 'fas fa-briefcase'
                        ];
                        $icon = $icons[$category] ?? 'fas fa-briefcase';
                    @endphp

                    <div class="col-md-6 col-lg-4 offer-item stagger-item" data-location="{{ $offer->location }}" data-duration="{{ $offer->duration }}" data-company="{{ $offer->company }}" style="animation-delay: {{ $index * 0.1 }}s">
                        <div class="offer-card">
                            @if($isNew || $isPopular)
                                <div class="card-header-custom">
                                    @if($isNew)
                                        <span class="badge badge-new">Nouveau</span>
                                    @endif
                                    @if($isPopular)
                                        <span class="badge badge-popular">Populaire</span>
                                    @endif
                                </div>
                            @endif
                            <div class="card-body p-4">
                                <h5 class="card-title">{{ $offer->title }}</h5>
                                <div class="company-info">
                                    <div class="company-icon">
                                        <i class="{{ $icon }}"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $offer->company }}</h6>
                                        <small class="text-muted">{{ $category }}</small>
                                    </div>
                                </div>
                                <div>
                                    <span class="location-badge">
                                        <i class="fas fa-map-marker-alt me-1"></i> {{ $offer->location }}
                                    </span>
                                    @if($offer->duration)
                                        <span class="duration-badge">
                                            <i class="fas fa-clock me-1"></i> {{ $offer->duration }}
                                        </span>
                                    @endif
                                </div>
                                <p class="card-description">{{ Str::limit($offer->description, 150) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Publié {{ $offer->created_at->diffForHumans() }}</small>
                                    <span class="badge bg-light text-purple" style="background: rgba(139, 95, 191, 0.1) !important; color: var(--primary) !important;">{{ rand(1, 5) }} poste(s) disponible(s)</span>
                                </div>
                            </div>
                            <div class="card-footer-custom">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('offers.show', ['id' => $offer->id]) }}" class="btn btn-details">Voir détails</a>

                                    @auth
                                        @if(auth()->id() == $offer->user_id)
                                            <div>
                                                <a href="{{ route('offers.edit', $offer->id) }}" class="btn btn-edit me-1">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-delete" onclick="return confirm('Supprimer cette offre?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state fade-in">
                <i class="fas fa-inbox"></i>
                <h4>Aucune offre disponible</h4>
                <p class="text-muted">Il n'y a actuellement aucune offre de mobilité correspondant à vos critères.</p>
                @auth
                    @if(auth()->user()->isSchool())
                        <a href="{{ route('offers.create') }}" class="btn btn-primary-custom mt-3">Publier la première offre</a>
                    @endif
                @endauth
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fonctionnalité de filtrage côté client
        document.addEventListener('DOMContentLoaded', function() {
            const locationFilter = document.getElementById('locationFilter');
            const durationFilter = document.getElementById('durationFilter');
            const companyFilter = document.getElementById('companyFilter');
            const applyFiltersBtn = document.getElementById('applyFilters');
            const offerItems = document.querySelectorAll('.offer-item');
            
            // Animation d'apparition des cartes
            const staggerItems = document.querySelectorAll('.stagger-item');
            staggerItems.forEach(item => {
                item.style.animation = `fadeIn 0.6s ease ${item.style.animationDelay} forwards`;
            });
            
            function filterOffers() {
                const locationValue = locationFilter.value.toLowerCase();
                const durationValue = durationFilter.value.toLowerCase();
                const companyValue = companyFilter.value.toLowerCase();
                
                let visibleCount = 0;
                
                offerItems.forEach(item => {
                    const itemLocation = item.getAttribute('data-location').toLowerCase();
                    const itemDuration = item.getAttribute('data-duration').toLowerCase();
                    const itemCompany = item.getAttribute('data-company').toLowerCase();
                    
                    const locationMatch = !locationValue || itemLocation.includes(locationValue);
                    const durationMatch = !durationValue || itemDuration.includes(durationValue);
                    const companyMatch = !companyValue || itemCompany.includes(companyValue);
                    
                    if (locationMatch && durationMatch && companyMatch) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0)';
                        }, 50);
                        visibleCount++;
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
                
                // Afficher/masquer l'état vide
                const emptyState = document.querySelector('.empty-state');
                const offersContainer = document.getElementById('offersContainer');
                
                if (visibleCount === 0 && offerItems.length > 0) {
                    if (!emptyState) {
                        const newEmptyState = document.createElement('div');
                        newEmptyState.className = 'empty-state fade-in';
                        newEmptyState.innerHTML = `
                            <i class="fas fa-inbox"></i>
                            <h4>Aucune offre trouvée</h4>
                            <p class="text-muted">Aucune offre ne correspond à vos critères de filtrage.</p>
                            <button id="resetFilters" class="btn btn-primary-custom mt-3">Réinitialiser les filtres</button>
                        `;
                        offersContainer.parentNode.insertBefore(newEmptyState, offersContainer.nextSibling);
                        
                        // Ajouter l'événement pour le bouton de réinitialisation
                        document.getElementById('resetFilters').addEventListener('click', resetFilters);
                    } else {
                        emptyState.classList.remove('d-none');
                    }
                } else {
                    if (emptyState) {
                        emptyState.classList.add('d-none');
                    }
                }
            }
            
            function resetFilters() {
                locationFilter.value = '';
                durationFilter.value = '';
                companyFilter.value = '';
                filterOffers();
                
                const emptyState = document.querySelector('.empty-state');
                if (emptyState && emptyState.id !== 'defaultEmptyState') {
                    emptyState.remove();
                }
            }
            
            // Événements
            applyFiltersBtn.addEventListener('click', filterOffers);
            
            // Réinitialiser les filtres lorsque les sélecteurs changent et qu'ils sont vides
            [locationFilter, durationFilter, companyFilter].forEach(select => {
                select.addEventListener('change', function() {
                    if (!this.value) {
                        filterOffers();
                    }
                });
            });
            
            // Filtrer automatiquement si tous les sélecteurs sont vides au chargement
            if (!locationFilter.value && !durationFilter.value && !companyFilter.value) {
                filterOffers();
            }
        });
    </script>
</body>
</html>
@endsection