<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobilité Internationale - ESPRIT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #7C3AED;
            --secondary: #06D6A0;
            --accent: #FF6B6B;
            --warning: #FFD166;
            --info: #118AB2;
            --dark: #1E1B4B;
            --light: #F8FAFF;
            --gradient-primary: linear-gradient(135deg, #7C3AED 0%, #8B5CF6 100%);
            --gradient-secondary: linear-gradient(135deg, #06D6A0 0%, #48BFE3 100%);
            --gradient-accent: linear-gradient(135deg, #FF6B6B 0%, #FF8E8E 100%);
            --gradient-dark: linear-gradient(135deg, #1E1B4B 0%, #312E81 100%);
            --card-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            --hover-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            --text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light);
            color: #2D3748;
            overflow-x: hidden;
        }
        
        /* Navigation moderne */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .nav-link {
            font-weight: 600;
            margin: 0 0.5rem;
            position: relative;
            color: #4A5568 !important;
            transition: all 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: 0;
            left: 0;
            background: var(--gradient-primary);
            border-radius: 10px;
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }
        
        .nav-link:hover {
            color: var(--primary) !important;
        }
        
        /* Hero Section améliorée */
        .hero-section {
            background: var(--gradient-dark);
            color: white;
            padding: 120px 0 100px;
            position: relative;
            overflow: hidden;
            min-height: 90vh;
            display: flex;
            align-items: center;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            animation: float 20s infinite linear;
        }
        
        @keyframes float {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-60px, -60px); }
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-weight: 800;
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            text-shadow: var(--text-shadow);
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            margin-bottom: 2.5rem;
            font-weight: 400;
            max-width: 600px;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .btn-hero-primary {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 10px 20px rgba(124, 58, 237, 0.3);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }
        
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(124, 58, 237, 0.4);
            color: white;
        }
        
        .btn-hero-secondary {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }
        
        .btn-hero-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            transform: translateY(-3px);
        }
        
        /* Cartes de statistiques améliorées */
        .stats-section {
            padding: 80px 0;
            background: white;
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem 2rem;
            text-align: center;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            transition: all 0.5s ease;
            border: 1px solid rgba(0, 0, 0, 0.03);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-primary);
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--hover-shadow);
        }
        
        .stat-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 10px 20px rgba(124, 58, 237, 0.2);
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stat-card:nth-child(2) .stat-icon {
            background: var(--gradient-secondary);
        }
        
        .stat-card:nth-child(2) .stat-number {
            background: var(--gradient-secondary);
            -webkit-background-clip: text;
        }
        
        .stat-card:nth-child(3) .stat-icon {
            background: var(--gradient-accent);
        }
        
        .stat-card:nth-child(3) .stat-number {
            background: var(--gradient-accent);
            -webkit-background-clip: text;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: #718096;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Section des offres complètement repensée */
        .offers-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #F8FAFF 0%, #F0F4FF 100%);
        }
        
        .section-title {
            font-weight: 800;
            font-size: 2.8rem;
            text-align: center;
            margin-bottom: 1rem;
            background: var(--gradient-dark);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .section-subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: #718096;
            max-width: 600px;
            margin: 0 auto 4rem;
        }
        
        .offer-card {
            border: none;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            transition: all 0.5s ease;
            overflow: hidden;
            background: white;
            position: relative;
        }
        
        .offer-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-primary);
        }
        
        .offer-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--hover-shadow);
        }
        
        .offer-header {
            padding: 1.5rem 1.5rem 0;
            position: relative;
        }
        
        .offer-badge {
            position: absolute;
            top: -15px;
            right: 20px;
            background: var(--gradient-primary);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(124, 58, 237, 0.3);
        }
        
        .offer-title {
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 0.5rem;
            color: #2D3748;
        }
        
        .offer-company {
            display: flex;
            align-items: center;
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .offer-body {
            padding: 0 1.5rem 1.5rem;
        }
        
        .offer-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            color: #718096;
            font-size: 0.9rem;
        }
        
        .meta-item i {
            margin-right: 0.5rem;
            color: var(--primary);
        }
        
        .offer-description {
            color: #4A5568;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }
        
        .offer-footer {
            padding: 1rem 1.5rem;
            background: #F7FAFC;
            border-top: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn-offer {
            border: none;
            border-radius: 50px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }
        
        .btn-view {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 5px 15px rgba(124, 58, 237, 0.2);
        }
        
        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
            color: white;
        }
        
        .btn-apply {
            background: var(--gradient-secondary);
            color: white;
            box-shadow: 0 5px 15px rgba(6, 214, 160, 0.2);
        }
        
        .btn-apply:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(6, 214, 160, 0.3);
            color: white;
        }
        
        /* Section À propos améliorée */
        .about-section {
            padding: 100px 0;
            background: white;
        }
        
        .about-content {
            display: flex;
            align-items: center;
        }
        
        .about-text {
            padding-right: 3rem;
        }
        
        .about-title {
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            background: var(--gradient-dark);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .about-subtitle {
            font-size: 1.2rem;
            color: #718096;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .feature-item {
            display: flex;
            margin-bottom: 2rem;
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gradient-primary);
            color: white;
            font-size: 1.8rem;
            margin-right: 1.5rem;
            flex-shrink: 0;
        }
        
        .feature-content h5 {
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #2D3748;
        }
        
        .feature-content p {
            color: #718096;
            line-height: 1.6;
        }
        
        .about-image {
            position: relative;
        }
        
        .about-image img {
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            transition: all 0.5s ease;
        }
        
        .about-image:hover img {
            transform: scale(1.02);
        }
        
        .floating-element {
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 20px;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            box-shadow: var(--card-shadow);
            animation: floatElement 6s ease-in-out infinite;
        }
        
        .floating-element:nth-child(2) {
            background: var(--gradient-secondary);
            width: 80px;
            height: 80px;
            top: -30px;
            right: -30px;
            animation-delay: 1s;
        }
        
        .floating-element:nth-child(3) {
            background: var(--gradient-accent);
            width: 60px;
            height: 60px;
            bottom: -20px;
            left: -20px;
            animation-delay: 2s;
        }
        
        @keyframes floatElement {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        /* Section Contact améliorée */
        .contact-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #1E1B4B 0%, #312E81 100%);
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .contact-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            animation: float 25s infinite linear;
        }
        
        .contact-title {
            font-weight: 800;
            font-size: 2.8rem;
            text-align: center;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }
        
        .contact-subtitle {
            text-align: center;
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 4rem;
            position: relative;
            z-index: 2;
        }
        
        .contact-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            z-index: 2;
            height: 100%;
        }
        
        .contact-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .contact-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        .contact-info h5 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .contact-info p {
            opacity: 0.9;
        }
        
        /* Footer amélioré */
        .footer {
            background: var(--dark);
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer-brand {
            font-weight: 800;
            font-size: 1.8rem;
            margin-bottom: 1rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .footer-description {
            color: #A5B4FC;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .footer-links h5 {
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: white;
        }
        
        .footer-links ul {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.8rem;
        }
        
        .footer-links a {
            color: #A5B4FC;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }
        
        .footer-bottom {
            border-top: 1px solid #374151;
            padding-top: 2rem;
            margin-top: 3rem;
            text-align: center;
            color: #A5B4FC;
        }
        
        /* Animations personnalisées */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.8s ease forwards;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .about-content {
                flex-direction: column;
            }
            
            .about-text {
                padding-right: 0;
                margin-bottom: 3rem;
            }
            
            .hero-buttons {
                justify-content: center;
            }
            
            .offer-footer {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .offer-actions {
                width: 100%;
                display: flex;
                justify-content: space-between;
            }
        }
        
        /* Particules flottantes */
        .floating-particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        
        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: floatParticle 15s infinite linear;
        }
        
        @keyframes floatParticle {
            0% {
                transform: translateY(100vh) translateX(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) translateX(100px) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-globe-americas me-2"></i>Mobilité ESPRIT
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#accueil">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#stats">Statistiques</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#offres">Offres</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                   @auth
   
        <li class="nav-item">
            <a class="nav-link" href="{{ route('reclamations.index') }}">Réclamation</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('applications.my') }}">Mes candidatures</a>
        </li>
   
@endauth

                    
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/dashboard"><i class="fas fa-tachometer-alt me-2"></i>Tableau de bord</a></li>
                                <li><a class="dropdown-item" href="/offers"><i class="fas fa-briefcase me-2"></i>Voir les offres</a></li>
                                @if(auth()->user()->isSchool())
                                    <li><a class="dropdown-item" href="/offers/create"><i class="fas fa-plus me-2"></i>Créer une offre</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="/logout" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="/login" class="btn btn-outline-primary me-2">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a href="/register" class="btn btn-primary">Inscription</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="accueil" class="hero-section">
        <div class="floating-particles" id="particles-container"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center hero-content">
                    <h1 class="hero-title" data-aos="fade-up">Plateforme de Mobilité Internationale</h1>
                    <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="200">
                        Connectez-vous avec des écoles partenaires du monde entier. Trouvez des opportunités de stages, d'échanges et de carrières internationales.
                    </p>
                    
                    <div class="hero-buttons" data-aos="fade-up" data-aos-delay="400">
                        <a href="/offers" class="btn btn-hero-primary">
                            <i class="fas fa-search me-2"></i>Explorer les offres
                        </a>
                        @guest
                            <a href="/register" class="btn btn-hero-secondary">
                                <i class="fas fa-user-plus me-2"></i>Commencer maintenant
                            </a>
                        @endguest
                        @auth
                            @if(auth()->user()->isSchool())
                                <a href="/offers/create" class="btn btn-hero-secondary">
                                    <i class="fas fa-plus me-2"></i>Publier une offre
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistiques -->
    <section id="stats" class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="stat-number">{{ $stats['total_offers'] }}</div>
                        <div class="stat-label">Offres Actives</div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="stat-number">{{ $stats['total_schools'] }}</div>
                        <div class="stat-label">Écoles Partenaires</div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="stat-number">{{ $stats['total_students'] }}</div>
                        <div class="stat-label">Étudiants Inscrits</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dernières Offres -->
    <section id="offres" class="offers-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Dernières Offres de Mobilité</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="200">
                Découvrez les dernières opportunités internationales proposées par nos écoles partenaires
            </p>
            
            @if($stats['recent_offers']->count() > 0)
                <div class="row">
                    @foreach($stats['recent_offers'] as $offer)
                        <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <div class="card offer-card h-100">
                                <div class="offer-badge">Nouveau</div>
                                <div class="offer-header">
                                    <h5 class="offer-title">{{ $offer->title }}</h5>
                                    <div class="offer-company">
                                        <i class="fas fa-university me-2"></i>{{ $offer->company }}
                                    </div>
                                </div>
                                <div class="offer-body">
                                    <div class="offer-meta">
                                        <div class="meta-item">
                                            <i class="fas fa-map-marker-alt"></i>{{ $offer->location }}
                                        </div>
                                        @if($offer->duration)
                                        <div class="meta-item">
                                            <i class="fas fa-clock"></i>{{ $offer->duration }}
                                        </div>
                                        @endif
                                    </div>
                                    <p class="offer-description">{{ Str::limit($offer->description, 120) }}</p>
                                </div>
                                <div class="offer-footer">
                                    <a href="{{ route('offers.details', $offer->id) }}" class="btn btn-offer btn-view">
                                        <i class="fas fa-eye me-2"></i>Voir détails
                                    </a>
                                    @auth
                                        @if(auth()->user()->isStudent())
                                            <form action="/applications" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="offer_id" value="{{ $offer->id }}">
                                                <button type="submit" class="btn btn-offer btn-apply">
                                                    <i class="fas fa-paper-plane me-2"></i>Postuler
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="text-center mt-5" data-aos="fade-up">
                    <a href="/offers" class="btn btn-hero-primary">
                        <i class="fas fa-list me-2"></i>Voir toutes les offres
                    </a>
                </div>
            @else
                <div class="text-center py-5" data-aos="fade-up">
                    <div class="empty-state">
                        <i class="fas fa-briefcase fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted">Aucune offre disponible pour le moment</h4>
                        <p class="text-muted mb-4">Revenez bientôt pour découvrir de nouvelles opportunités</p>
                        @auth
                            @if(auth()->user()->isSchool())
                                <a href="/offers/create" class="btn btn-hero-primary">
                                    <i class="fas fa-plus me-2"></i>Créer la première offre
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- À propos -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="row align-items-center about-content">
                <div class="col-lg-6 about-text" data-aos="fade-right">
                    <h2 class="about-title">À propos de notre plateforme</h2>
                    <p class="about-subtitle">
                        Notre plateforme connecte les étudiants d'ESPRIT avec des opportunités de mobilité internationale dans le monde entier.
                    </p>
                    
                    <div class="feature-item" data-aos="fade-right" data-aos-delay="200">
                        <div class="feature-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="feature-content">
                            <h5>Pour les Étudiants</h5>
                            <p>Trouvez des stages, des échanges académiques et des opportunités de carrière à l'international.</p>
                        </div>
                    </div>
                    
                    <div class="feature-item" data-aos="fade-right" data-aos-delay="400">
                        <div class="feature-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="feature-content">
                            <h5>Pour les Écoles Partenaires</h5>
                            <p>Publiez vos offres et recrutez des étudiants talentueux d'ESPRIT.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 about-image" data-aos="fade-left">
                    <img src="https://cdn.pixabay.com/photo/2017/08/01/00/38/manager-2562327_1280.jpg" 
                         alt="Mobilité internationale" 
                         class="img-fluid rounded">
                    <div class="floating-element">
                        <i class="fas fa-globe-americas"></i>
                    </div>
                    <div class="floating-element">
                        <i class="fas fa-plane"></i>
                    </div>
                    <div class="floating-element">
                        <i class="fas fa-handshake"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="contact-section">
        <div class="container">
            <h2 class="contact-title" data-aos="fade-up">Contactez-nous</h2>
            <p class="contact-subtitle" data-aos="fade-up" data-aos-delay="200">
                Nous sommes là pour répondre à toutes vos questions sur la mobilité internationale
            </p>
            
            <div class="row">
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-info">
                            <h5>Email</h5>
                            <p>mobilite@esprit.tn</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-info">
                            <h5>Téléphone</h5>
                            <p>+216 70 000 000</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-info">
                            <h5>Adresse</h5>
                            <p>ESPRIT, Tunisie</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand">Mobilité ESPRIT</div>
                    <p class="footer-description">
                        Plateforme officielle de mobilité internationale d'ESPRIT. 
                        Connectons les talents avec les opportunités mondiales.
                    </p>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <div class="footer-links">
                        <h5>Navigation</h5>
                        <ul>
                            <li><a href="#accueil">Accueil</a></li>
                            <li><a href="#offres">Offres</a></li>
                            <li><a href="#about">À propos</a></li>
                            <li><a href="#contact">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mb-4">
                    <div class="footer-links">
                        <h5>Liens utiles</h5>
                        <ul>
                            <li><a href="/login">Connexion</a></li>
                            <li><a href="/register">Inscription</a></li>
                            <li><a href="/offers">Toutes les offres</a></li>
                            <li><a href="/dashboard">Tableau de bord</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mb-4">
                    <div class="footer-links">
                        <h5>Ressources</h5>
                        <ul>
                            <li><a href="#">Guide de mobilité</a></li>
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">Témoignages</a></li>
                            <li><a href="#">Partenaires</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 ESPRIT. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialiser AOS (Animations On Scroll)
        AOS.init({
            duration: 1000,
            easing: 'ease-in-out',
            once: true
        });
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Smooth scroll pour les ancres
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Créer des particules flottantes
        function createParticles() {
            const container = document.getElementById('particles-container');
            const particleCount = 15;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                // Taille aléatoire
                const size = Math.random() * 10 + 5;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                
                // Position de départ aléatoire
                particle.style.left = `${Math.random() * 100}%`;
                
                // Délai d'animation aléatoire
                particle.style.animationDelay = `${Math.random() * 15}s`;
                
                // Durée d'animation aléatoire
                particle.style.animationDuration = `${Math.random() * 10 + 15}s`;
                
                container.appendChild(particle);
            }
        }
        
        // Initialiser les particules au chargement
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            
            // Animation d'entrée pour les éléments
            const animatedElements = document.querySelectorAll('.fade-in-up');
            animatedElements.forEach((el, index) => {
                setTimeout(() => {
                    el.classList.add('fade-in-up');
                }, index * 200);
            });
        });
    </script>
</body>
</html>