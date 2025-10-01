<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Mobilité ESPRIT') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
            
            :root {
                --primary: #667eea;
                --primary-dark: #5a6fd8;
                --secondary: #764ba2;
                --sidebar-width: 280px;
                --sidebar-collapsed-width: 80px;
            }
            
            * {
                font-family: 'Poppins', sans-serif;
            }
            
            .app-layout {
                display: flex;
                min-height: 100vh;
                background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            }
            
            /* Sidebar Styles */
            .sidebar {
                width: var(--sidebar-width);
                background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
                color: white;
                transition: all 0.3s ease;
                position: fixed;
                height: 100vh;
                z-index: 1000;
                box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            }
            
            .sidebar.collapsed {
                width: var(--sidebar-collapsed-width);
            }
            
            .sidebar-header {
                padding: 25px 20px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                display: flex;
                align-items: center;
                gap: 15px;
            }
            
            .logo {
                width: 40px;
                height: 40px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.2rem;
                backdrop-filter: blur(10px);
            }
            
            .app-name {
                font-size: 1.3rem;
                font-weight: 600;
                transition: opacity 0.3s ease;
            }
            
            .sidebar.collapsed .app-name {
                opacity: 0;
                visibility: hidden;
            }
            
            .sidebar-menu {
                padding: 20px 0;
            }
            
            .menu-section {
                margin-bottom: 25px;
            }
            
            .section-title {
                padding: 0 20px 10px;
                font-size: 0.8rem;
                text-transform: uppercase;
                opacity: 0.7;
                letter-spacing: 1px;
                transition: opacity 0.3s ease;
            }
            
            .sidebar.collapsed .section-title {
                opacity: 0;
                visibility: hidden;
            }
            
            .menu-items {
                list-style: none;
                padding: 0;
                margin: 0;
            }
            
            .menu-item {
                margin: 5px 15px;
            }
            
            .menu-link {
                display: flex;
                align-items: center;
                gap: 15px;
                padding: 12px 15px;
                color: white;
                text-decoration: none;
                border-radius: 10px;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }
            
            .menu-link::before {
                content: '';
                position: absolute;
                left: -100%;
                top: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
                transition: left 0.5s;
            }
            
            .menu-link:hover::before {
                left: 100%;
            }
            
            .menu-link:hover {
                background: rgba(255, 255, 255, 0.1);
                transform: translateX(5px);
            }
            
            .menu-link.active {
                background: rgba(255, 255, 255, 0.15);
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            }
            
            .menu-link.active::after {
                content: '';
                position: absolute;
                right: 0;
                top: 50%;
                transform: translateY(-50%);
                width: 3px;
                height: 60%;
                background: white;
                border-radius: 2px;
            }
            
            .menu-icon {
                width: 20px;
                text-align: center;
                font-size: 1.1rem;
                transition: transform 0.3s ease;
            }
            
            .menu-link:hover .menu-icon {
                transform: scale(1.1);
            }
            
            .menu-text {
                font-weight: 500;
                transition: opacity 0.3s ease;
                white-space: nowrap;
            }
            
            .sidebar.collapsed .menu-text {
                opacity: 0;
                visibility: hidden;
            }
            
            .menu-badge {
                background: rgba(255, 255, 255, 0.2);
                padding: 2px 8px;
                border-radius: 10px;
                font-size: 0.7rem;
                margin-left: auto;
                transition: opacity 0.3s ease;
            }
            
            .sidebar.collapsed .menu-badge {
                opacity: 0;
                visibility: hidden;
            }
            
            /* Main Content */
            .main-content {
                flex: 1;
                margin-left: var(--sidebar-width);
                transition: margin-left 0.3s ease;
            }
            
            .sidebar.collapsed ~ .main-content {
                margin-left: var(--sidebar-collapsed-width);
            }
            
            .top-bar {
                background: white;
                padding: 15px 30px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                display: flex;
                justify-content: space-between;
                align-items: center;
                position: sticky;
                top: 0;
                z-index: 100;
            }
            
            .toggle-sidebar {
                background: none;
                border: none;
                font-size: 1.2rem;
                color: var(--primary);
                cursor: pointer;
                padding: 8px;
                border-radius: 8px;
                transition: all 0.3s ease;
            }
            
            .toggle-sidebar:hover {
                background: #f1f5f9;
                transform: rotate(180deg);
            }
            
            .user-menu {
                display: flex;
                align-items: center;
                gap: 15px;
            }
            
            .user-info {
                text-align: right;
            }
            
            .user-name {
                font-weight: 600;
                color: var(--dark);
                margin: 0;
            }
            
            .user-role {
                font-size: 0.8rem;
                color: #64748b;
                margin: 0;
            }
            
            .user-avatar {
                width: 40px;
                height: 40px;
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: 600;
            }
            
            .page-content {
                padding: 30px;
                min-height: calc(100vh - 80px);
            }
            
            /* Responsive */
            @media (max-width: 768px) {
                .sidebar {
                    transform: translateX(-100%);
                }
                
                .sidebar.mobile-open {
                    transform: translateX(0);
                }
                
                .main-content {
                    margin-left: 0;
                }
                
                .sidebar.mobile-open ~ .main-content {
                    margin-left: 0;
                }
            }
            
            /* Buttons Styles */
            .btn-sidebar {
                background: rgba(255, 255, 255, 0.1);
                border: 2px solid rgba(255, 255, 255, 0.2);
                color: white;
                padding: 10px 20px;
                border-radius: 25px;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 10px;
                transition: all 0.3s ease;
                font-weight: 500;
                margin: 10px 20px;
                width: calc(100% - 40px);
                justify-content: center;
            }
            
            .btn-sidebar:hover {
                background: rgba(255, 255, 255, 0.2);
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            }
            
            .btn-sidebar.primary {
                background: rgba(255, 255, 255, 0.2);
                border-color: rgba(255, 255, 255, 0.3);
            }
            
            .sidebar.collapsed .btn-sidebar span {
                display: none;
            }
            
            .sidebar.collapsed .btn-sidebar {
                width: auto;
                padding: 10px;
                border-radius: 50%;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="app-layout">
            <!-- Sidebar -->
            <aside class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <div class="logo">
                        <i class="fas fa-globe-americas"></i>
                    </div>
                    <div class="app-name">Mobilité ESPRIT</div>
                </div>
                
                <!-- Boutons d'action principaux -->
                <div class="menu-section">
                    <a href="{{ route('offers.create') }}" class="btn-sidebar primary">
                        <i class="fas fa-plus"></i>
                        <span>Nouvelle Offre</span>
                    </a>
                    <a href="{{ route('offers.index') }}" class="btn-sidebar">
                        <i class="fas fa-search"></i>
                        <span>Voir Offres</span>
                    </a>
                </div>
                
                <!-- Menu Navigation -->
                <nav class="sidebar-menu">
                    <div class="menu-section">
                        <div class="section-title">Navigation</div>
                        <ul class="menu-items">
                            <li class="menu-item">
                                <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                    <i class="fas fa-tachometer-alt menu-icon"></i>
                                    <span class="menu-text">Tableau de bord</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('offers.index') }}" class="menu-link {{ request()->routeIs('offers.*') ? 'active' : '' }}">
                                    <i class="fas fa-briefcase menu-icon"></i>
                                    <span class="menu-text">Offres</span>
                                    <span class="menu-badge">{{ \App\Models\Offer::count() }}</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('applications.index') }}" class="menu-link {{ request()->routeIs('offers.*') ? 'active' : '' }}">
                                    <i class="fas fa-file-alt menu-icon"></i>
                                    <span class="menu-text">Candidatures</span>
                                    <span class="menu-badge">{{ \App\Models\Application::count() }}</span>
        </a>
                            </li>
                            <li class="menu-item">
                                <a href="/users" class="menu-link">
                                    <i class="fas fa-users menu-icon"></i>
                                    <span class="menu-text">Utilisateurs</span>
                                    <span class="menu-badge">{{ \App\Models\User::count() }}</span>
                                </a>
                            </li>
                              <li class="menu-item">
                                <a href="reclamations" class="menu-link">
                                    <i class="fas fa-users menu-icon"></i>
                                    <span class="menu-text">Réclamations</span>
                                    <span class="menu-badge">{{ \App\Models\User::count() }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="menu-section">
                        <div class="section-title">Mon Espace</div>
                        <ul class="menu-items">
                            <li class="menu-item">
                                <a href="/profile" class="menu-link">
                                    <i class="fas fa-user-edit menu-icon"></i>
                                    <span class="menu-text">Mon Profil</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="/messages" class="menu-link">
                                    <i class="fas fa-envelope menu-icon"></i>
                                    <span class="menu-text">Messages</span>
                                    <span class="menu-badge">3</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="/notifications" class="menu-link">
                                    <i class="fas fa-bell menu-icon"></i>
                                    <span class="menu-text">Notifications</span>
                                    <span class="menu-badge">5</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="/settings" class="menu-link">
                                    <i class="fas fa-cog menu-icon"></i>
                                    <span class="menu-text">Paramètres</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="menu-section">
                        <div class="section-title">Support</div>
                        <ul class="menu-items">
                            <li class="menu-item">
                                <a href="/help" class="menu-link">
                                    <i class="fas fa-question-circle menu-icon"></i>
                                    <span class="menu-text">Aide & Support</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="/documentation" class="menu-link">
                                    <i class="fas fa-book menu-icon"></i>
                                    <span class="menu-text">Documentation</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <a href="{{ route('logout') }}" 
                                       onclick="event.preventDefault(); this.closest('form').submit();" 
                                       class="menu-link">
                                        <i class="fas fa-sign-out-alt menu-icon"></i>
                                        <span class="menu-text">Déconnexion</span>
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </div>
                </nav>
            </aside>

            <!-- Main Content -->
            <div class="main-content">
                <!-- Top Bar -->
                <div class="top-bar">
                    <button class="toggle-sidebar" id="toggleSidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <!-- Page Heading -->
                    @isset($header)
                        <div class="page-header">
                            {{ $header }}
                        </div>
                    @endisset
                    
                    <div class="user-menu">
                        <div class="user-info">
                            <div class="user-name">{{ Auth::user()->name }}</div>
                            <div class="user-role">{{ ucfirst(Auth::user()->type) }}</div>
                        </div>
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>

                <!-- Page Content -->
                <main class="page-content">
                    @yield('content')
                </main>
            </div>
        </div>

        <script>
            // Toggle sidebar
            document.getElementById('toggleSidebar').addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                sidebar.classList.toggle('collapsed');
                
                // Change icon
                const icon = this.querySelector('i');
                if (sidebar.classList.contains('collapsed')) {
                    icon.className = 'fas fa-chevron-right';
                } else {
                    icon.className = 'fas fa-bars';
                }
            });
            
            // Mobile menu toggle
            function toggleMobileMenu() {
                const sidebar = document.getElementById('sidebar');
                sidebar.classList.toggle('mobile-open');
            }
            
            // Auto-collapse on mobile
            if (window.innerWidth < 768) {
                document.getElementById('sidebar').classList.add('collapsed');
            }
            
            // Update badges (exemple)
            setInterval(() => {
                // Simulation de mise à jour des badges
                const badges = document.querySelectorAll('.menu-badge');
                badges.forEach(badge => {
                    const current = parseInt(badge.textContent);
                    if (current < 10) {
                        badge.textContent = current + Math.floor(Math.random() * 2);
                    }
                });
            }, 10000);
        </script>
    </body>
</html>