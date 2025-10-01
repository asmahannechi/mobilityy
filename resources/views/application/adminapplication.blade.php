@extends('layouts.app')

    @section('content')
    <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Candidatures</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --success-color: #4cc9f0;
            --danger-color: #f72585;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --card-bg: #ffffff;
            --hover-effect: rgba(67, 97, 238, 0.1);
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding-bottom: 2rem;
        }

        .header-section {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 2rem 0;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .card-custom {
            background: var(--card-bg);
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .application-item {
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease;
        }

        .application-item:last-child {
            border-bottom: none;
        }

        .application-item:hover {
            background-color: var(--hover-effect);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-accepted {
            background-color: #d1edff;
            color: #0c5460;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        .btn-action {
            border-radius: 50px;
            padding: 0.5rem 1.2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            margin: 0.2rem;
        }

        .btn-view {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .btn-accept {
            background: linear-gradient(45deg, #4CAF50, #8BC34A);
            color: white;
        }

        .btn-reject {
            background: linear-gradient(45deg, #F44336, #E91E63);
            color: white;
        }

        .btn-action:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .stats-card {
            text-align: center;
            padding: 1.5rem;
            border-radius: 15px;
            color: white;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-total {
            background: linear-gradient(45deg, #4361ee, #3a0ca3);
        }

        .stats-pending {
            background: linear-gradient(45deg, #FF9800, #FF5722);
        }

        .stats-accepted {
            background: linear-gradient(45deg, #4CAF50, #8BC34A);
        }

        .stats-rejected {
            background: linear-gradient(45deg, #F44336, #E91E63);
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0.5rem 0;
        }

        .stats-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        .filter-section {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding-left: 2.5rem;
            border-radius: 50px;
            border: 1px solid #ddd;
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 1rem 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #dee2e6;
        }

        .cv-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .cv-link:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }

        .pagination-custom .page-link {
            border-radius: 50px;
            margin: 0 0.2rem;
            border: none;
            color: var(--primary-color);
        }

        .pagination-custom .page-item.active .page-link {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .application-item {
                padding: 1rem;
            }
            
            .btn-action {
                display: block;
                width: 100%;
                margin-bottom: 0.5rem;
            }
            
            .actions-container {
                text-align: center;
                display: flex;          /* active le mode flex pour aligner les enfants */
    gap: 0.5rem;            /* espace entre les boutons */
    justify-content: flex-start; /* ou flex-end si tu veux aligner à droite */
    flex-wrap: wrap;        /* permet aux boutons de passer à la ligne si trop petits */
}
            }

           
    

.actions-container .btn {
    white-space: nowrap;    /* empêche le texte de se casser sur deux lignes */
}

        
    </style>
</head>
<body>
    <div class="header-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-5 fw-bold animate__animated animate__fadeInLeft">Gestion des Candidatures</h1>
                    <p class="lead animate__animated animate__fadeInLeft animate__delay-1s">Visualisez et gérez toutes les candidatures reçues</p>
                </div>
                <div class="col-md-4 text-end animate__animated animate__fadeInRight">
                    <i class="fas fa-file-alt fa-4x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card stats-total animate__animated animate__fadeInUp">
                    <i class="fas fa-list-alt fa-2x"></i>
                    <div class="stats-number">24</div>
                    <div class="stats-label">Total Candidatures</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card stats-pending animate__animated animate__fadeInUp animate__delay-1s">
                    <i class="fas fa-clock fa-2x"></i>
                    <div class="stats-number">12</div>
                    <div class="stats-label">En Attente</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card stats-accepted animate__animated animate__fadeInUp animate__delay-2s">
                    <i class="fas fa-check-circle fa-2x"></i>
                    <div class="stats-number">8</div>
                    <div class="stats-label">Acceptées</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card stats-rejected animate__animated animate__fadeInUp animate__delay-3s">
                    <i class="fas fa-times-circle fa-2x"></i>
                    <div class="stats-number">4</div>
                    <div class="stats-label">Refusées</div>
                </div>
            </div>
        </div>

        <!-- Filter and Search Section -->
        <div class="filter-section animate__animated animate__fadeIn">
            <div class="row">
                <div class="col-md-6">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control" placeholder="Rechercher un candidat, une offre...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option selected>Tous les statuts</option>
                        <option>En attente</option>
                        <option>Acceptée</option>
                        <option>Refusée</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option selected>Trier par</option>
                        <option>Date (plus récent)</option>
                        <option>Date (plus ancien)</option>
                        <option>Nom (A-Z)</option>
                        <option>Nom (Z-A)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Success Alert -->
        <div class="alert alert-success alert-custom animate__animated animate__fadeIn">
            <i class="fas fa-check-circle me-2"></i> Le statut de la candidature a été mis à jour avec succès.
        </div>

        <!-- Applications List -->
        <div class="card-custom animate__animated animate__fadeIn">
            <div class="card-header bg-transparent border-bottom-0 py-3">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i> Liste des Candidatures</h5>
            </div>
            <div class="card-body p-0">
                <!-- Application Item 1 -->
                @foreach($applications as $application)
<div class="application-item fade-in">
    <div class="row align-items-center">
        <!-- ID -->
        <div class="col-md-1">
            <div class="fw-bold text-primary">#{{ $application->id }}</div>
        </div>

        <!-- Nom + Email du candidat -->
        <div class="col-md-2">
            <div class="fw-bold">{{ $application->user->name }}</div>
            <small class="text-muted">{{ $application->user->email }}</small>
        </div>

        <!-- Offre -->
        <div class="col-md-2">
            <div class="text-truncate">{{ $application->offer->title }}</div>
        </div>

        <!-- CV -->
        <div class="col-md-2">
@if($application->cv)
    <a href="{{ asset('storage/' . $application->cv) }}" target="_blank" class="cv-link">
        <i class="fas fa-file-pdf me-1"></i> Voir le CV
    </a>
@else
    <span class="text-muted">Pas de CV</span>
@endif

        </div>

        <!-- Statut -->
        <div class="col-md-2">
            @if($application->status === 'accepted')
                <span class="status-badge status-accepted">Acceptée</span>
            @elseif($application->status === 'rejected')
                <span class="status-badge status-rejected">Refusée</span>
            @else
                <span class="status-badge status-pending">En attente</span>
            @endif
        </div>

        <!-- Actions -->
        <div class="col-md-3 actions-container">
         

            <form action="{{ route('applications.updateStatus', $application->id) }}" 
                  method="POST" style="display:inline;">
                @csrf
                <input type="hidden" name="status" value="accepted">
                <button type="submit" class="btn btn-action btn-accept btn-sm">
                    <i class="fas fa-check me-1"></i> Accepter
                </button>
            </form>

            <form action="{{ route('applications.updateStatus', $application->id) }}" 
                  method="POST" style="display:inline;">
                @csrf
                <input type="hidden" name="status" value="rejected">
                <button type="submit" class="btn btn-action btn-reject btn-sm">
                    <i class="fas fa-times me-1"></i> Refuser
                </button>
            </form>
        </div>
    </div>
</div>
@endforeach


                
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination pagination-custom justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Précédent</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Suivant</a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation to application items
            const applicationItems = document.querySelectorAll('.application-item');
            
            applicationItems.forEach((item, index) => {
                // Add delay for staggered animation
                item.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Add hover effects to buttons
            const buttons = document.querySelectorAll('.btn-action');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            });
            
            // Simulate status update
            const statusButtons = document.querySelectorAll('.btn-accept, .btn-reject');
            statusButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const applicationItem = this.closest('.application-item');
                    const statusBadge = applicationItem.querySelector('.status-badge');
                    
                    if (this.classList.contains('btn-accept')) {
                        statusBadge.textContent = 'Acceptée';
                        statusBadge.className = 'status-badge status-accepted';
                        this.disabled = true;
                        applicationItem.querySelector('.btn-reject').disabled = false;
                    } else if (this.classList.contains('btn-reject')) {
                        statusBadge.textContent = 'Refusée';
                        statusBadge.className = 'status-badge status-rejected';
                        this.disabled = true;
                        applicationItem.querySelector('.btn-accept').disabled = false;
                    }
                    
                    // Show success message
                    const alert = document.querySelector('.alert');
                    alert.classList.remove('d-none');
                    alert.classList.add('animate__fadeIn');
                    
                    // Hide alert after 3 seconds
                    setTimeout(() => {
                        alert.classList.add('animate__fadeOut');
                        setTimeout(() => {
                            alert.classList.add('d-none');
                            alert.classList.remove('animate__fadeOut');
                        }, 500);
                    }, 3000);
                });
            });
        });
    </script>
</body>
</html>
@endsection