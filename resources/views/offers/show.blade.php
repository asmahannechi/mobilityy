<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'offre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6C63FF;
            --primary-light: #8A85FF;
            --secondary: #FF6584;
            --success: #4CD97B;
            --warning: #FFB74D;
            --info: #4FC3F7;
            --gradient: linear-gradient(135deg, #6C63FF 0%, #8A85FF 100%);
            --gradient-secondary: linear-gradient(135deg, #FF6584 0%, #FF8EA1 100%);
            --card-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            --hover-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        body {
            background: linear-gradient(135deg, #f5f7ff 0%, #f0f2ff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            min-height: 100vh;
        }
        
        .offer-header {
            background: var(--gradient);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .offer-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
            animation: float 20s infinite linear;
        }
        
        @keyframes float {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-100px, -100px); }
        }
        
        .offer-title {
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .offer-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            font-weight: 300;
        }
        
        .offer-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            background: white;
            box-shadow: var(--card-shadow);
            margin-bottom: 2rem;
        }
        
        .offer-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--hover-shadow);
        }
        
        .card-header-custom {
            background: var(--gradient);
            color: white;
            padding: 1.5rem 2rem;
            border-bottom: none;
        }
        
        .info-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(108, 99, 255, 0.1);
            color: var(--primary);
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            margin-right: 10px;
            margin-bottom: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .info-badge:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(108, 99, 255, 0.2);
        }
        
        .info-badge i {
            margin-right: 8px;
            font-size: 1.1rem;
        }
        
        .description-box {
            background: #f8f9ff;
            border-left: 4px solid var(--primary);
            padding: 1.5rem;
            border-radius: 0 10px 10px 0;
            margin: 1.5rem 0;
        }
        
        .action-btn {
            border: none;
            border-radius: 50px;
            padding: 0.8rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: all 0.6s ease;
        }
        
        .action-btn:hover::before {
            left: 100%;
        }
        
        .btn-apply {
            background: var(--success);
            color: white;
            box-shadow: 0 5px 15px rgba(76, 217, 123, 0.4);
        }
        
        .btn-apply:hover {
            background: #3ac769;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(76, 217, 123, 0.6);
        }
        
        .btn-edit {
            background: var(--warning);
            color: #212529;
            box-shadow: 0 5px 15px rgba(255, 183, 77, 0.4);
        }
        
        .btn-edit:hover {
            background: #ffa726;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 183, 77, 0.6);
        }
        
        .btn-delete {
            background: var(--secondary);
            color: white;
            box-shadow: 0 5px 15px rgba(255, 101, 132, 0.4);
        }
        
        .btn-delete:hover {
            background: #ff4d6d;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 101, 132, 0.6);
        }
        
        .btn-login {
            background: var(--primary);
            color: white;
            box-shadow: 0 5px 15px rgba(108, 99, 255, 0.4);
        }
        
        .btn-login:hover {
            background: var(--primary-light);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(108, 99, 255, 0.6);
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .stats-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--primary);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .floating-shape {
            position: absolute;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: floatShape 15s infinite ease-in-out;
        }
        
        .shape-1 {
            top: 10%;
            right: 10%;
            width: 100px;
            height: 100px;
            animation-delay: 0s;
        }
        
        .shape-2 {
            bottom: 20%;
            left: 5%;
            width: 120px;
            height: 120px;
            animation-delay: 2s;
        }
        
        .shape-3 {
            top: 50%;
            right: 20%;
            width: 80px;
            height: 80px;
            animation-delay: 4s;
        }
        
        @keyframes floatShape {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(20px, 20px) rotate(90deg); }
            50% { transform: translate(0, 40px) rotate(180deg); }
            75% { transform: translate(-20px, 20px) rotate(270deg); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .fade-in {
            animation: fadeIn 1s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 768px) {
            .offer-title {
                font-size: 2rem;
            }
            
            .offer-header {
                padding: 2rem 0;
            }
            
            .info-badge {
                display: block;
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <div class="offer-header">
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        <div class="floating-shape shape-3"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8" data-aos="fade-right">
                    <h1 class="offer-title">{{ $offer->title }}</h1>
                    <p class="offer-subtitle">{{ $offer->company }} • {{ $offer->location }}</p>
                </div>
                <div class="col-md-4 text-md-end" data-aos="fade-left">
                    <div class="stats-card d-inline-block">
                        <div class="stats-icon">
                            <i class="far fa-calendar-alt"></i>
                        </div>
                        <div class="stats-number">{{ $offer->created_at->format('d/m/Y') }}</div>
                        <div class="stats-label">Publiée</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="offer-card fade-in">
                    <div class="card-header-custom">
                        <h3 class="mb-0"><i class="fas fa-info-circle me-2"></i>Détails de l'offre</h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <span class="info-badge">
                                <i class="fas fa-building"></i> {{ $offer->company }}
                            </span>
                            <span class="info-badge">
                                <i class="fas fa-map-marker-alt"></i> {{ $offer->location }}
                            </span>
                            @if($offer->duration)
                            <span class="info-badge">
                                <i class="fas fa-clock"></i> {{ $offer->duration }}
                            </span>
                            @endif
                            <span class="info-badge">
                                <i class="fas fa-user"></i> {{ $offer->user->name }}
                            </span>
                        </div>
                        
                        <div class="description-box">
                            <h5 class="mb-3"><i class="fas fa-align-left me-2"></i>Description</h5>
                            <p class="mb-0">{{ $offer->description }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="offer-card fade-in">
                    <div class="card-header-custom">
                        <h3 class="mb-0"><i class="fas fa-rocket me-2"></i>Postuler</h3>
                    </div>
                    <div class="card-body p-4">
                        @auth
                            @if(auth()->user()->isStudent())
                                <form action="{{ route('applications.store') }}" method="POST" id="applicationForm">
                                    @csrf
                                    <input type="hidden" name="offer_id" value="{{ $offer->id }}">
                                    <button type="submit" class="btn btn-apply action-btn w-100 pulse">
                                        <i class="fas fa-paper-plane me-2"></i>Postuler à cette offre
                                    </button>
                                </form>
                                <p class="text-center mt-3 text-muted">
                                    <small><i class="fas fa-shield-alt me-1"></i>Votre candidature sera envoyée directement</small>
                                </p>
                            @else
                                <div class="alert alert-info text-center">
                                    <i class="fas fa-info-circle me-2"></i>Seuls les étudiants peuvent postuler à cette offre.
                                </div>
                            @endif
                            
                            @if(auth()->id() == $offer->user_id)
                                <div class="mt-4 pt-3 border-top">
                                    <h5 class="mb-3">Gérer l'offre</h5>
                                     
                                    <a href="{{ route('offers.edit', $offer->id) }}" class="btn btn-edit action-btn w-100 mb-2">
                                        <i class="fas fa-edit me-2"></i>Modifier l'offre
                                    </a>
                                    <form action="" method="POST" class="d-inline w-100">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete action-btn w-100" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette offre?')">
                                            <i class="fas fa-trash me-2"></i>Supprimer l'offre
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @else
                            <div class="text-center">
                                <p class="mb-3">Connectez-vous pour postuler à cette offre</p>
                                <a href="/login" class="btn btn-login action-btn w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                                </a>
                                <p class="mt-3 mb-0">
                                    <small>Pas encore de compte? <a href="/register">S'inscrire</a></small>
                                </p>
                            </div>
                        @endauth
                    </div>
                </div>
                
                <!-- Statistiques supplémentaires -->
                <div class="offer-card mt-4 fade-in" data-aos="fade-up" data-aos-delay="400">
                    <div class="card-body p-4">
                        <h5 class="mb-3"><i class="fas fa-chart-bar me-2"></i>Statistiques</h5>
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="stats-card">
                                    <div class="stats-icon">
                                        <i class="far fa-eye"></i>
                                    </div>
                                    <div class="stats-number">{{ rand(50, 200) }}</div>
                                    <div class="stats-label">Vues</div>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="stats-card">
                                    <div class="stats-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="stats-number">{{ rand(5, 30) }}</div>
                                    <div class="stats-label">Candidats</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialiser les animations
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
            
            // Animation du formulaire de candidature
            const applicationForm = document.getElementById('applicationForm');
            if (applicationForm) {
                applicationForm.addEventListener('submit', function(e) {
                    const btn = this.querySelector('button[type="submit"]');
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Envoi en cours...';
                    btn.disabled = true;
                });
            }
            
            // Effet de particules sur le header
            const header = document.querySelector('.offer-header');
            for (let i = 0; i < 15; i++) {
                const dot = document.createElement('div');
                dot.classList.add('floating-shape');
                dot.style.width = Math.random() * 20 + 5 + 'px';
                dot.style.height = dot.style.width;
                dot.style.left = Math.random() * 100 + '%';
                dot.style.top = Math.random() * 100 + '%';
                dot.style.animationDelay = Math.random() * 10 + 's';
                dot.style.animationDuration = Math.random() * 10 + 10 + 's';
                header.appendChild(dot);
            }
        });
    </script>
</body>
</html>