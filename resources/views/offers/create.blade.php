<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publier une nouvelle offre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #7C3AED;
            --primary-light: #8B5CF6;
            --primary-dark: #6D28D9;
            --secondary: #06D6A0;
            --accent: #FF6B6B;
            --gradient: linear-gradient(135deg, #7C3AED 0%, #8B5CF6 100%);
            --gradient-secondary: linear-gradient(135deg, #06D6A0 0%, #48BFE3 100%);
            --card-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            --hover-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            --input-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        body {
            background: linear-gradient(135deg, #F8FAFF 0%, #F0F4FF 100%);
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2D3748;
            min-height: 100vh;
            padding-bottom: 2rem;
        }
        
        .create-header {
            background: var(--gradient);
            color: white;
            padding: 4rem 0;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
            border-radius: 0 0 30px 30px;
        }
        
        .create-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M50 50h-4v-2h4v-4h2v4h4v2h-4v4h-2v-4zm0-40h-4v-2h4v-4h2v4h4v2h-4v4h-2v-4zM10 50H6v-2h4v-4h2v4h4v2h-4v4h-2v-4zM10 10H6V8h4V4h2v4h4v2h-4v4h-2v-4z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            animation: float 25s infinite linear;
        }
        
        @keyframes float {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-80px, -80px); }
        }
        
        .header-content {
            position: relative;
            z-index: 2;
        }
        
        .create-title {
            font-weight: 800;
            font-size: 3rem;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .create-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            font-weight: 400;
        }
        
        .icon-container {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            animation: pulse 3s infinite;
        }
        
        .form-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            background: white;
            box-shadow: var(--card-shadow);
            transition: all 0.4s ease;
            margin-bottom: 2rem;
        }
        
        .form-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        
        .card-header-custom {
            background: var(--gradient);
            color: white;
            padding: 1.8rem 2rem;
            border-bottom: none;
            position: relative;
            overflow: hidden;
        }
        
        .card-header-custom::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-secondary);
        }
        
        .form-label {
            font-weight: 600;
            color: #4A5568;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
        }
        
        .form-label i {
            margin-right: 10px;
            color: var(--primary);
            font-size: 1.1rem;
        }
        
        .form-control {
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            padding: 0.9rem 1.2rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #F7FAFC;
            box-shadow: var(--input-shadow);
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
            background: white;
            transform: translateY(-2px);
        }
        
        .form-control:hover {
            border-color: #CBD5E0;
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 150px;
        }
        
        .btn-primary-custom {
            background: var(--gradient);
            border: none;
            border-radius: 50px;
            padding: 1rem 2.5rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.4s ease;
            box-shadow: 0 10px 20px rgba(124, 58, 237, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: all 0.6s ease;
        }
        
        .btn-primary-custom:hover::before {
            left: 100%;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(124, 58, 237, 0.4);
        }
        
        .btn-secondary-custom {
            background: #F1F5F9;
            color: #64748B;
            border: 2px solid #E2E8F0;
            border-radius: 50px;
            padding: 1rem 2.5rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .btn-secondary-custom:hover {
            background: #E2E8F0;
            color: #475569;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .input-group {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 1.2rem;
            z-index: 5;
        }
        
        .character-count {
            position: absolute;
            right: 15px;
            bottom: 10px;
            font-size: 0.8rem;
            color: #A0AEC0;
        }
        
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: floatShape 15s infinite ease-in-out;
        }
        
        .shape-1 {
            top: 15%;
            right: 10%;
            width: 80px;
            height: 80px;
            animation-delay: 0s;
        }
        
        .shape-2 {
            bottom: 25%;
            left: 5%;
            width: 100px;
            height: 100px;
            animation-delay: 2s;
        }
        
        .shape-3 {
            top: 60%;
            right: 20%;
            width: 60px;
            height: 60px;
            animation-delay: 4s;
        }
        
        @keyframes floatShape {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(20px, 20px) rotate(90deg); }
            50% { transform: translate(0, 40px) rotate(180deg); }
            75% { transform: translate(-20px, 20px) rotate(270deg); }
        }
        
        .required-field::after {
            content: " *";
            color: var(--accent);
        }
        
        .form-section {
            margin-bottom: 2.5rem;
            padding: 0 0.5rem;
        }
        
        .form-section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #EDF2F7;
            display: flex;
            align-items: center;
        }
        
        .form-section-title i {
            margin-right: 10px;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        .info-box {
            background: linear-gradient(135deg, #F0F9FF 0%, #E0F2FE 100%);
            border-left: 4px solid var(--primary);
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 2rem;
        }
        
        .error-message {
            background: #FEF2F2;
            color: #DC2626;
            border-left: 4px solid #DC2626;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-top: 0.5rem;
            font-size: 0.9rem;
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .field-with-error .form-control {
            border-color: #DC2626;
            background: #FEF2F2;
        }
        
        .success-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--gradient-secondary);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(6, 214, 160, 0.3);
            z-index: 1000;
            display: flex;
            align-items: center;
            animation: slideInRight 0.5s ease;
        }
        
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @media (max-width: 768px) {
            .create-title {
                font-size: 2.2rem;
            }
            
            .create-header {
                padding: 2.5rem 0;
                border-radius: 0 0 20px 20px;
            }
            
            .btn-primary-custom, .btn-secondary-custom {
                width: 100%;
                margin-bottom: 1rem;
            }
            
            .icon-container {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <div class="create-header">
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        <div class="floating-shape shape-3"></div>
        <div class="container header-content">
            <div class="row align-items-center">
                <div class="col-lg-8 text-center text-lg-start">
                    <div class="icon-container mx-auto mx-lg-0">
                        <i class="fas fa-plus text-white fa-3x"></i>
                    </div>
                    <h1 class="create-title" data-aos="fade-right">Publier une nouvelle offre</h1>
                    <p class="create-subtitle" data-aos="fade-right" data-aos-delay="200">
                        Remplissez les informations de votre offre de mobilité
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0" data-aos="fade-left">
                    <div class="d-inline-block bg-white rounded-pill px-4 py-2 shadow">
                        <i class="fas fa-rocket text-primary me-2"></i>
                        <span class="text-dark fw-bold">Création</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="form-card" data-aos="fade-up">
                    <div class="card-header-custom">
                        <h2 class="mb-0"><i class="fas fa-edit me-2"></i>Informations de l'offre</h2>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('offers.store') }}" method="POST" id="createOfferForm">
                            @csrf
                            
                            <div class="form-section">
                                <h3 class="form-section-title"><i class="fas fa-heading"></i>Informations principales</h3>
                                
                                <div class="mb-4 @error('title') field-with-error @enderror">
                                    <label for="title" class="form-label required-field">
                                        <i class="fas fa-tag"></i>Titre de l'offre
                                    </label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="title" name="title" 
                                               placeholder="Ex: Stage en développement web"
                                               required maxlength="100" value="{{ old('title') }}">
                                        <span class="input-icon"><i class="fas fa-heading"></i></span>
                                        <div class="character-count"><span id="titleCount">0</span>/100</div>
                                    </div>
                                    @error('title')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="mb-4 @error('company') field-with-error @enderror">
                                    <label for="company" class="form-label required-field">
                                        <i class="fas fa-building"></i>École/Entreprise
                                    </label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="company" name="company" 
                                               placeholder="Nom de l'établissement"
                                               required maxlength="80" value="{{ old('company') }}">
                                        <span class="input-icon"><i class="fas fa-building"></i></span>
                                        <div class="character-count"><span id="companyCount">0</span>/80</div>
                                    </div>
                                    @error('company')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="form-section">
                                <h3 class="form-section-title"><i class="fas fa-map-marker-alt"></i>Localisation</h3>
                                
                                <div class="mb-4 @error('location') field-with-error @enderror">
                                    <label for="location" class="form-label required-field">
                                        <i class="fas fa-location-dot"></i>Lieu
                                    </label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="location" name="location" 
                                               placeholder="Ex: Paris, France"
                                               required maxlength="60" value="{{ old('location') }}">
                                        <span class="input-icon"><i class="fas fa-map-marker-alt"></i></span>
                                        <div class="character-count"><span id="locationCount">0</span>/60</div>
                                    </div>
                                    @error('location')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="mb-4 @error('duration') field-with-error @enderror">
                                    <label for="duration" class="form-label">
                                        <i class="fas fa-clock"></i>Durée
                                    </label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="duration" name="duration" 
                                               placeholder="Ex: 6 mois, 1 an..."
                                               value="{{ old('duration') }}" maxlength="30">
                                        <span class="input-icon"><i class="fas fa-clock"></i></span>
                                        <div class="character-count"><span id="durationCount">0</span>/30</div>
                                    </div>
                                    @error('duration')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="form-section">
                                <h3 class="form-section-title"><i class="fas fa-align-left"></i>Description</h3>
                                
                                <div class="mb-4 @error('description') field-with-error @enderror">
                                    <label for="description" class="form-label required-field">
                                        <i class="fas fa-file-text"></i>Description détaillée
                                    </label>
                                    <div class="input-group">
                                        <textarea class="form-control" id="description" name="description" 
                                                  rows="6" placeholder="Décrivez en détail l'offre : missions, compétences requises, avantages..."
                                                  required maxlength="1000">{{ old('description') }}</textarea>
                                        <div class="character-count"><span id="descriptionCount">0</span>/1000</div>
                                    </div>
                                    <div class="form-text mt-2">
                                        <i class="fas fa-info-circle me-1"></i>Décrivez précisément l'offre, les missions et les compétences requises.
                                    </div>
                                    @error('description')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-4 border-top">
                                <button type="submit" class="btn btn-primary-custom pulse mb-3 mb-md-0">
                                    <i class="fas fa-paper-plane me-2"></i>Publier l'offre
                                </button>
                                <a href="{{ route('offers.index') }}" class="btn btn-secondary-custom">
                                    <i class="fas fa-times me-2"></i>Annuler
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="info-box" data-aos="fade-up" data-aos-delay="200">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-info-circle text-primary mt-1 me-3 fa-lg"></i>
                        <div>
                            <h5 class="text-primary mb-2">Champs obligatoires</h5>
                            <p class="mb-0 text-primary">Les champs marqués d'un astérisque (*) sont obligatoires. Assurez-vous de fournir des informations claires et détaillées pour attirer les meilleurs candidats.</p>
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
            
            // Compteur de caractères
            function updateCharacterCount(field, countElement) {
                const count = field.value.length;
                countElement.textContent = count;
                
                if (count > field.maxLength * 0.9) {
                    countElement.style.color = '#FF6B6B';
                } else if (count > field.maxLength * 0.7) {
                    countElement.style.color = '#FBBF24';
                } else {
                    countElement.style.color = '#A0AEC0';
                }
            }
            
            // Initialiser les compteurs
            const titleField = document.getElementById('title');
            const titleCount = document.getElementById('titleCount');
            updateCharacterCount(titleField, titleCount);
            
            const companyField = document.getElementById('company');
            const companyCount = document.getElementById('companyCount');
            updateCharacterCount(companyField, companyCount);
            
            const locationField = document.getElementById('location');
            const locationCount = document.getElementById('locationCount');
            updateCharacterCount(locationField, locationCount);
            
            const durationField = document.getElementById('duration');
            const durationCount = document.getElementById('durationCount');
            updateCharacterCount(durationField, durationCount);
            
            const descriptionField = document.getElementById('description');
            const descriptionCount = document.getElementById('descriptionCount');
            updateCharacterCount(descriptionField, descriptionCount);
            
            // Écouter les changements
            titleField.addEventListener('input', () => updateCharacterCount(titleField, titleCount));
            companyField.addEventListener('input', () => updateCharacterCount(companyField, companyCount));
            locationField.addEventListener('input', () => updateCharacterCount(locationField, locationCount));
            durationField.addEventListener('input', () => updateCharacterCount(durationField, durationCount));
            descriptionField.addEventListener('input', () => updateCharacterCount(descriptionField, descriptionCount));
            
            // Validation du formulaire
            const form = document.getElementById('createOfferForm');
            form.addEventListener('submit', function(e) {
                const btn = this.querySelector('button[type="submit"]');
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Publication en cours...';
                btn.disabled = true;
                
                // Simulation de délai pour l'animation
                setTimeout(() => {
                    btn.innerHTML = '<i class="fas fa-check me-2"></i>Offre publiée !';
                }, 1500);
            });
            
            // Ajouter des particules flottantes
            const header = document.querySelector('.create-header');
            for (let i = 0; i < 12; i++) {
                const dot = document.createElement('div');
                dot.classList.add('floating-shape');
                dot.style.width = Math.random() * 40 + 10 + 'px';
                dot.style.height = dot.style.width;
                dot.style.left = Math.random() * 100 + '%';
                dot.style.top = Math.random() * 100 + '%';
                dot.style.animationDelay = Math.random() * 10 + 's';
                dot.style.animationDuration = Math.random() * 20 + 15 + 's';
                dot.style.background = 'rgba(255, 255, 255, ' + (Math.random() * 0.2 + 0.1) + ')';
                header.appendChild(dot);
            }
            
            // Animation d'entrée pour les champs
            const formElements = document.querySelectorAll('.form-control');
            formElements.forEach((element, index) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    element.style.transition = 'all 0.5s ease';
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, index * 100 + 500);
            });
        });
    </script>
</body>
</html>