
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Candidatures</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4361ee',
                        secondary: '#3a0ca3',
                        success: '#4cc9f0',
                        danger: '#f72585',
                        light: '#f8f9fa',
                        dark: '#212529',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .card-hover {
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-en_attente {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-acceptee {
            background-color: #d1edff;
            color: #0c5460;
        }
        
        .status-refusee {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .btn-action {
            transition: all 0.3s ease;
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1rem;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .btn-edit {
            background: linear-gradient(45deg, #fbbf24, #f59e0b);
            color: white;
        }
        
        .btn-delete {
            background: linear-gradient(45deg, #ef4444, #dc2626);
            color: white;
        }
        
        .cv-link {
            color: #4361ee;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .cv-link:hover {
            color: #3a0ca3;
            text-decoration: underline;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6b7280;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #d1d5db;
        }
        
        .application-card {
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        
        .alert-success {
            background: linear-gradient(45deg, #10b981, #059669);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .search-filter {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .pagination-item {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            margin: 0 0.25rem;
            transition: all 0.3s ease;
        }
        
        .pagination-item.active {
            background: linear-gradient(45deg, #4361ee, #3a0ca3);
            color: white;
        }
        
        .pagination-item:not(.active):not(.disabled):hover {
            background-color: #f3f4f6;
        }
    </style>
</head>
<body class="min-h-screen py-8">
    <div class="max-w-6xl mx-auto px-4">
        <!-- En-tête -->
        <div class="mb-8 text-center animate__animated animate__fadeInDown">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                Mes Candidatures
            </h1>
            <p class="text-gray-600 mt-2">Gérez et suivez l'état de vos candidatures</p>
        </div>

        <!-- Alertes de succès -->
        @if(session('success'))
            <div class="alert-success mb-6 animate__animated animate__fadeIn">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-3"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Cartes de statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="stats-card animate__animated animate__fadeInLeft">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-file-alt text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold">{{ $applications->count() }}</p>
                        <p class="text-gray-600">Total des candidatures</p>
                    </div>
                </div>
            </div>
            
            <div class="stats-card animate__animated animate__fadeInUp">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold">{{ $applications->where('status', 'EN_ATTENTE')->count() }}</p>
                        <p class="text-gray-600">En attente</p>
                    </div>
                </div>
            </div>
            
            <div class="stats-card animate__animated animate__fadeInRight">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold">{{ $applications->where('status', 'ACCEPTEE')->count() }}</p>
                        <p class="text-gray-600">Acceptées</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Barre de recherche et filtres -->
        <div class="search-filter mb-6 animate__animated animate__fadeIn">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    <input type="text" placeholder="Rechercher par nom d'offre..." 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                
                <select class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente">En attente</option>
                    <option value="acceptee">Acceptée</option>
                    <option value="refusee">Refusée</option>
                </select>
                
                <select class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="">Trier par</option>
                    <option value="recent">Plus récent</option>
                    <option value="ancien">Plus ancien</option>
                    <option value="alphabetique">Ordre alphabétique</option>
                </select>
            </div>
        </div>

        <!-- Liste des candidatures -->
        <div class="space-y-6">
            @forelse($applications as $index => $application)
                <div class="application-card bg-white rounded-xl overflow-hidden card-hover" style="animation-delay: {{ $index * 0.1 }}s">
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row md:items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <h3 class="text-xl font-semibold text-gray-800 mr-3">{{ $application->offer->title }}</h3>
                                    <span class="status-badge status-{{ strtolower($application->status) }}">
                                        {{ $application->status }}
                                    </span>
                                </div>
                                <p class="text-gray-600 mb-4">Postulé le {{ $application->created_at->format('d/m/Y') }}</p>
                                <div class="flex items-center text-gray-500">
                                    <i class="fas fa-building mr-2"></i>
                                    <span class="mr-4">{{ $application->offer->company ?? 'Non spécifié' }}</span>
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    <span>{{ $application->offer->location ?? 'Non spécifié' }}</span>
                                </div>
                            </div>
                            
                            <div class="mt-4 md:mt-0 flex flex-col sm:flex-row gap-3">
                                <a href="{{ route('applications.edit', $application->id) }}" class="btn-action btn-edit text-center">
                                    <i class="fas fa-edit mr-2"></i>Modifier
                                </a>
                                <form action="{{ route('applications.destroy', $application->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn-action btn-delete delete-btn">
                                        <i class="fas fa-trash mr-2"></i>Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
                            @if($application->cv)
                                <a href="{{ asset('storage/cv/' . $application->cv) }}" target="_blank" class="cv-link">
                                    <i class="fas fa-file-pdf mr-2"></i>Voir mon CV
                                </a>
                            @else
                                <span class="text-gray-500">Aucun CV joint</span>
                            @endif
                            <div class="text-sm text-gray-500">
                                Dernière mise à jour: {{ $application->updated_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state bg-white rounded-xl p-8 text-center animate__animated animate__fadeIn">
                    <i class="fas fa-file-alt"></i>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucune candidature pour le moment</h3>
                    <p class="text-gray-600 mb-4">Commencez par postuler à une offre d'emploi pour voir vos candidatures ici.</p>
                    <a href="{{ route('offers.index') }}" class="inline-block px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition duration-300">
                        Parcourir les offres
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination - Version sécurisée -->
        @if(method_exists($applications, 'links'))
            @if($applications->hasPages())
                <div class="mt-8 flex justify-center animate__animated animate__fadeIn">
                    <div class="flex space-x-2">
                        {{ $applications->links() }}
                    </div>
                </div>
            @endif
        @endif
    </div>

    <!-- Modal de confirmation de suppression -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4 animate__animated animate__fadeInUp">
            <div class="flex items-center mb-4">
                <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Confirmer la suppression</h3>
            </div>
            <p class="text-gray-600 mb-6">Êtes-vous sûr de vouloir supprimer cette candidature ? Cette action est irréversible.</p>
            <div class="flex justify-end space-x-3">
                <button id="cancelDelete" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-300">
                    Annuler
                </button>
                <button id="confirmDelete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition duration-300">
                    Supprimer
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation des cartes de candidature
            const applicationCards = document.querySelectorAll('.application-card');
            applicationCards.forEach(card => {
                card.style.animationDelay = card.style.animationDelay;
            });
            
            // Gestion de la suppression
            const deleteButtons = document.querySelectorAll('.delete-btn');
            const deleteModal = document.getElementById('deleteModal');
            const cancelDelete = document.getElementById('cancelDelete');
            const confirmDelete = document.getElementById('confirmDelete');
            
            let currentForm = null;
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    currentForm = this.closest('.delete-form');
                    deleteModal.classList.remove('hidden');
                    deleteModal.classList.add('animate__fadeIn');
                });
            });
            
            cancelDelete.addEventListener('click', function() {
                deleteModal.classList.add('hidden');
                currentForm = null;
            });
            
            confirmDelete.addEventListener('click', function() {
                if (currentForm) {
                    currentForm.submit();
                }
            });
            
            // Effet de survol sur les cartes de statistiques
            const statsCards = document.querySelectorAll('.stats-card');
            statsCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Filtrage et recherche (fonctionnalité côté client)
            const searchInput = document.querySelector('input[type="text"]');
            const statusFilter = document.querySelectorAll('select')[0];
            
            function filterApplications() {
                const searchTerm = searchInput.value.toLowerCase();
                const statusValue = statusFilter.value;
                const applications = document.querySelectorAll('.application-card');
                
                applications.forEach(app => {
                    const title = app.querySelector('h3').textContent.toLowerCase();
                    const status = app.querySelector('.status-badge').textContent.toLowerCase();
                    
                    const matchesSearch = title.includes(searchTerm);
                    const matchesStatus = !statusValue || status.includes(statusValue);
                    
                    if (matchesSearch && matchesStatus) {
                        app.style.display = 'block';
                    } else {
                        app.style.display = 'none';
                    }
                });
            }
            
            searchInput.addEventListener('input', filterApplications);
            statusFilter.addEventListener('change', filterApplications);
        });
    </script>
</body>
</html>
