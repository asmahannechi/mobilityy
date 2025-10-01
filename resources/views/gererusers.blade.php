<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #7C3AED;
            --secondary: #06D6A0;
            --accent: #FF6B6B;
            --warning: #FFD166;
            --info: #118AB2;
            --gradient-primary: linear-gradient(135deg, #7C3AED 0%, #8B5CF6 100%);
            --gradient-secondary: linear-gradient(135deg, #06D6A0 0%, #48BFE3 100%);
            --gradient-accent: linear-gradient(135deg, #FF6B6B 0%, #FF8E8E 100%);
            --gradient-warning: linear-gradient(135deg, #FFD166 0%, #FFE08E 100%);
            --card-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            --hover-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        
        body {
            background: linear-gradient(135deg, #F8FAFF 0%, #F0F4FF 100%);
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2D3748;
            min-height: 100vh;
        }
        
        .users-header {
            background: var(--gradient-primary);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
            border-radius: 0 0 30px 30px;
        }
        
        .users-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            animation: float 20s infinite linear;
        }
        
        @keyframes float {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-60px, -60px); }
        }
        
        .header-content {
            position: relative;
            z-index: 2;
        }
        
        .users-title {
            font-weight: 800;
            font-size: 2.8rem;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .users-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            font-weight: 400;
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
            border-left: 4px solid;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        
        .stats-card.students {
            border-left-color: var(--primary);
        }
        
        .stats-card.schools {
            border-left-color: var(--secondary);
        }
        
        .stats-card.total {
            border-left-color: var(--info);
        }
        
        .stats-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stats-number {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stats-card.students .stats-number {
            color: var(--primary);
        }
        
        .stats-card.schools .stats-number {
            color: var(--secondary);
        }
        
        .stats-card.total .stats-number {
            color: var(--info);
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        
        .users-table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            margin-bottom: 2rem;
        }
        
        .table-header {
            background: var(--gradient-primary);
            color: white;
            padding: 1.5rem 2rem;
        }
        
        .table-title {
            margin: 0;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        
        .table-title i {
            margin-right: 10px;
        }
        
        .modern-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .modern-table thead {
            background: linear-gradient(135deg, #F8FAFF 0%, #F0F4FF 100%);
        }
        
        .modern-table th {
            padding: 1.2rem 1.5rem;
            text-align: left;
            font-weight: 600;
            color: #4A5568;
            border-bottom: 2px solid #E2E8F0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
        }
        
        .modern-table td {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid #F1F5F9;
            transition: all 0.3s ease;
        }
        
        .modern-table tbody tr {
            transition: all 0.3s ease;
        }
        
        .modern-table tbody tr:hover {
            background: #F8FAFF;
            transform: translateX(5px);
        }
        
        .modern-table tbody tr:hover td {
            border-color: #E2E8F0;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
            font-size: 1.1rem;
        }
        
        .avatar-student {
            background: var(--gradient-primary);
        }
        
        .avatar-school {
            background: var(--gradient-secondary);
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-details {
            margin-left: 15px;
        }
        
        .user-name {
            font-weight: 600;
            color: #2D3748;
            margin-bottom: 2px;
        }
        
        .user-email {
            font-size: 0.85rem;
            color: #718096;
        }
        
        .user-type {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .type-student {
            background: rgba(124, 58, 237, 0.1);
            color: var(--primary);
        }
        
        .type-school {
            background: rgba(6, 214, 160, 0.1);
            color: var(--secondary);
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-active {
            background: rgba(6, 214, 160, 0.1);
            color: var(--secondary);
        }
        
        .status-inactive {
            background: rgba(255, 107, 107, 0.1);
            color: var(--accent);
        }
        
        .btn-action {
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-delete {
            background: var(--gradient-accent);
            color: white;
            box-shadow: 0 4px 10px rgba(255, 107, 107, 0.3);
        }
        
        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(255, 107, 107, 0.4);
        }
        
        .btn-view {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 4px 10px rgba(124, 58, 237, 0.3);
            margin-right: 0.5rem;
        }
        
        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(124, 58, 237, 0.4);
        }
        
        .search-box {
            position: relative;
            max-width: 300px;
        }
        
        .search-box input {
            padding-left: 2.5rem;
            border-radius: 50px;
            border: 2px solid #E2E8F0;
            transition: all 0.3s ease;
        }
        
        .search-box input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #A0AEC0;
        }
        
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: floatShape 15s infinite ease-in-out;
        }
        
        .shape-1 {
            top: 10%;
            right: 10%;
            width: 80px;
            height: 80px;
            animation-delay: 0s;
        }
        
        .shape-2 {
            bottom: 20%;
            left: 5%;
            width: 100px;
            height: 100px;
            animation-delay: 2s;
        }
        
        .shape-3 {
            top: 50%;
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
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #718096;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #CBD5E0;
        }
        
        @media (max-width: 768px) {
            .users-title {
                font-size: 2.2rem;
            }
            
            .users-header {
                padding: 2rem 0;
                border-radius: 0 0 20px 20px;
            }
            
            .modern-table {
                display: block;
                overflow-x: auto;
            }
            
            .table-header {
                padding: 1rem;
            }
        }
        
        .pagination-custom .page-link {
            border: none;
            color: var(--primary);
            font-weight: 600;
        }
        
        .pagination-custom .page-item.active .page-link {
            background: var(--gradient-primary);
            color: white;
        }
    </style>
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <div class="users-header">
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        <div class="floating-shape shape-3"></div>
        <div class="container header-content">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="users-title" data-aos="fade-right">Gestion des Utilisateurs</h1>
                    <p class="users-subtitle" data-aos="fade-right" data-aos-delay="200">
                        Gérez l'ensemble des utilisateurs de la plateforme
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end" data-aos="fade-left">
                    <div class="d-inline-block bg-white rounded-pill px-4 py-2 shadow">
                        <i class="fas fa-users text-primary me-2"></i>
                        <span class="text-dark fw-bold">{{ $users->total() }} utilisateurs</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Cartes de statistiques -->
        <div class="row mb-4" data-aos="fade-up">
            <div class="col-md-4">
                <div class="stats-card total">
                    <div class="stats-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stats-number">{{ $totalUsers }}</div>
                    <div class="stats-label">Total Utilisateurs</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card students">
                    <div class="stats-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stats-number">{{ $studentCount }}</div>
                    <div class="stats-label">Étudiants</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card schools">
                    <div class="stats-icon">
                        <i class="fas fa-school"></i>
                    </div>
                    <div class="stats-number">{{ $schoolCount }}</div>
                    <div class="stats-label">Écoles</div>
                </div>
            </div>
        </div>

        <!-- Tableau des utilisateurs -->
        <div class="users-table-container" data-aos="fade-up" data-aos-delay="200">
            <div class="table-header d-flex justify-content-between align-items-center">
                <h2 class="table-title"><i class="fas fa-list"></i>Liste des Utilisateurs</h2>
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="form-control" placeholder="Rechercher..." id="searchInput">
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Type</th>
                            <th>Date d'inscription</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr data-aos="fade-right" data-aos-delay="{{ $loop->index * 100 }}">
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar {{ $user->isStudent() ? 'avatar-student' : 'avatar-school' }}">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="user-details">
                                        <div class="user-name">{{ $user->name }}</div>
                                        <div class="user-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="user-type {{ $user->isStudent() ? 'type-student' : 'type-school' }}">
                                    {{ $user->isStudent() ? 'Étudiant' : 'École' }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                <span class="status-badge status-active">
                                    <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                                    Actif
                                </span>
                            </td>
                            <td>
                                <div class="d-flex">
                                    
                                    <form action="" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" 
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')"
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fas fa-users-slash"></i>
                                    <h4>Aucun utilisateur trouvé</h4>
                                    <p>Aucun utilisateur n'est actuellement enregistré sur la plateforme.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
        <div class="d-flex justify-content-center" data-aos="fade-up">
            <nav>
                <ul class="pagination pagination-custom">
                    {{ $users->links() }}
                </ul>
            </nav>
        </div>
        @endif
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
            
            // Fonction de recherche
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const rows = document.querySelectorAll('.modern-table tbody tr');
                    
                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            row.style.display = '';
                            row.style.animation = 'fadeIn 0.5s ease';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
            
            // Animation des lignes du tableau
            const tableRows = document.querySelectorAll('.modern-table tbody tr');
            tableRows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-20px)';
                
                setTimeout(() => {
                    row.style.transition = 'all 0.5s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateX(0)';
                }, index * 100);
            });
            
            // Confirmation de suppression
            const deleteButtons = document.querySelectorAll('.btn-delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')) {
                        e.preventDefault();
                    }
                });
            });
            
            // Ajouter des particules flottantes
            const header = document.querySelector('.users-header');
            for (let i = 0; i < 8; i++) {
                const dot = document.createElement('div');
                dot.classList.add('floating-shape');
                dot.style.width = Math.random() * 30 + 10 + 'px';
                dot.style.height = dot.style.width;
                dot.style.left = Math.random() * 100 + '%';
                dot.style.top = Math.random() * 100 + '%';
                dot.style.animationDelay = Math.random() * 10 + 's';
                dot.style.animationDuration = Math.random() * 15 + 15 + 's';
                dot.style.background = 'rgba(255, 255, 255, ' + (Math.random() * 0.2 + 0.1) + ')';
                header.appendChild(dot);
            }
        });
        
        // CSS pour l'animation de fadeIn
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>