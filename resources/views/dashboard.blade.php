@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="dashboard-title">Tableau de Bord - Statistiques</h1>

    <!-- KPI Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card bg-primary animate-card card-1">
                <div class="particles" id="particles-1"></div>
                <div class="stat-card-content">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-value" id="totalOffres">{{ $totalOffres }}</div>
                    <div class="stat-label">Total Offres</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card bg-info animate-card card-2">
                <div class="particles" id="particles-2"></div>
                <div class="stat-card-content">
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-value" id="totalCandidatures">{{ $totalCandidatures }}</div>
                    <div class="stat-label">Candidatures</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card bg-success animate-card card-3">
                <div class="particles" id="particles-3"></div>
                <div class="stat-card-content">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value" id="candidaturesAcceptees">{{ $candidaturesAcceptees }}</div>
                    <div class="stat-label">Acceptées</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card bg-danger animate-card card-4">
                <div class="particles" id="particles-4"></div>
                <div class="stat-card-content">
                    <div class="stat-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-value" id="candidaturesRefusees">{{ $candidaturesRefusees }}</div>
                    <div class="stat-label">Refusées</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row">
        <div class="col-md-6">
            <div class="chart-card chart-animate chart-1">
                <div class="card-header d-flex align-items-center">
                    <i class="fas fa-chart-bar me-2"></i>
                    Évolution des Offres par Mois
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="offresParMoisChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="chart-card chart-animate chart-2">
                <div class="card-header d-flex align-items-center">
                    <i class="fas fa-chart-pie me-2"></i>
                    Répartition des Offres par Type
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="offresParTypeChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
    // Données pour les graphiques depuis le contrôleur
  const offresParMoisData = {
    labels: {!! json_encode(array_keys($offresParMois)) !!},
    data: {!! json_encode(array_values($offresParMois)) !!}
};



    // Animation de comptage
    function animateValue(id, start, end, duration) {
        const obj = document.getElementById(id);
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            obj.innerHTML = value;
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }
    
    // Création des particules
    function createParticles(containerId, count) {
        const container = document.getElementById(containerId);
        for (let i = 0; i < count; i++) {
            const particle = document.createElement('div');
            particle.classList.add('particle');
            particle.style.left = `${Math.random() * 100}%`;
            particle.style.animationDelay = `${Math.random() * 6}s`;
            particle.style.animationDuration = `${4 + Math.random() * 4}s`;
            container.appendChild(particle);
        }
    }
    
    // Initialisation des graphiques
    function initCharts() {
        // Graphique en barres - Offres par mois
        const offresParMoisCtx = document.getElementById('offresParMoisChart').getContext('2d');
        const offresParMoisChart = new Chart(offresParMoisCtx, {
            type: 'bar',
            data: {
                labels: offresParMoisData.labels,
                datasets: [{
                    label: 'Nombre d\'offres',
                    data: offresParMoisData.data,
                    backgroundColor: '#6a4c93',
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        display: false 
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.7)',
                        titleFont: { size: 14 },
                        bodyFont: { size: 14 },
                        padding: 10,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeOutQuart'
                }
            }
        });
        
        // Graphique en camembert - Offres par type
        const offresParTypeCtx = document.getElementById('offresParTypeChart').getContext('2d');
        const offresParTypeChart = new Chart(offresParTypeCtx, {
            type: 'doughnut',
            data: {
                labels: offresParTypeData.labels,
                datasets: [{
                    data: offresParTypeData.data,
                    backgroundColor: offresParTypeData.colors,
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.7)',
                        titleFont: { size: 14 },
                        bodyFont: { size: 14 },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '60%',
                animation: {
                    duration: 2000,
                    easing: 'easeOutQuart'
                }
            }
        });
    }
    
    // Initialisation après le chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
        // Créer les particules pour chaque carte
        createParticles('particles-1', 8);
        createParticles('particles-2', 8);
        createParticles('particles-3', 8);
        createParticles('particles-4', 8);
        
        // Démarrer les animations de comptage
        setTimeout(() => {
            animateValue('totalOffres', 0, {{ $totalOffres }}, 2000);
            animateValue('totalCandidatures', 0, {{ $totalCandidatures }}, 2000);
            animateValue('candidaturesAcceptees', 0, {{ $candidaturesAcceptees }}, 2000);
            animateValue('candidaturesRefusees', 0, {{ $candidaturesRefusees }}, 2000);
        }, 500);
        
        // Ajouter un effet de pulse sur la première carte
        document.querySelector('.card-1').classList.add('pulse');
        
        // Initialiser les graphiques
        initCharts();
    });
</script>

<style>
    :root {
        --primary: #4361ee;
        --info: #3a86ff;
        --success: #06d6a0;
        --danger: #ef476f;
        --dark: #1a1a2e;
        --light: #f8f9fa;
        --purple: #6a4c93;
        --orange: #ff9e00;
    }
    
    body {
        background-color: #f5f7fb;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 20px;
    }
    
    .dashboard-title {
        color: var(--dark);
        margin-bottom: 30px;
        font-weight: 700;
        text-align: center;
    }
    
    .stat-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        position: relative;
        margin-bottom: 25px;
        height: 180px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        cursor: pointer;
    }
    
    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
        z-index: 1;
    }
    
    .stat-card-content {
        position: relative;
        z-index: 2;
        text-align: center;
        padding: 20px;
    }
    
    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 15px;
        display: inline-block;
        animation: float 3s ease-in-out infinite;
    }
    
    .stat-value {
        font-size: 2.2rem;
        font-weight: 800;
        margin: 10px 0;
        text-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    
    .stat-label {
        font-size: 1rem;
        font-weight: 500;
        opacity: 0.9;
        letter-spacing: 0.5px;
    }
    
    .bg-primary {
        background: linear-gradient(135deg, var(--primary), #5a7aff);
    }
    
    .bg-info {
        background: linear-gradient(135deg, var(--info), #5d9eff);
    }
    
    .bg-success {
        background: linear-gradient(135deg, var(--success), #2ce6b5);
    }
    
    .bg-danger {
        background: linear-gradient(135deg, var(--danger), #ff6b8b);
    }
    
    .pulse {
        animation: pulse 2s infinite;
    }
    
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
    
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0.4); }
        70% { box-shadow: 0 0 0 15px rgba(67, 97, 238, 0); }
        100% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0); }
    }
    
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
    
    .animate-card {
        animation: fadeInUp 0.6s ease-out forwards;
        opacity: 0;
    }
    
    .card-1 { animation-delay: 0.1s; }
    .card-2 { animation-delay: 0.2s; }
    .card-3 { animation-delay: 0.3s; }
    .card-4 { animation-delay: 0.4s; }
    
    /* Effet de particules */
    .particles {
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
        width: 4px;
        height: 4px;
        background-color: rgba(255, 255, 255, 0.5);
        border-radius: 50%;
        animation: particle-float 6s infinite linear;
    }
    
    @keyframes particle-float {
        0% {
            transform: translateY(100%) translateX(0);
            opacity: 0;
        }
        10% {
            opacity: 1;
        }
        90% {
            opacity: 1;
        }
        100% {
            transform: translateY(-100%) translateX(20px);
            opacity: 0;
        }
    }
    
    /* Styles pour les graphiques */
    .chart-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        overflow: hidden;
        margin-bottom: 25px;
    }
    
    .chart-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.12);
    }
    
    .chart-card .card-header {
        background: linear-gradient(135deg, #ffffff, #f8f9fa);
        border-bottom: 1px solid rgba(0,0,0,0.05);
        font-weight: 600;
        color: var(--dark);
        padding: 15px 20px;
    }
    
    .chart-card .card-body {
        padding: 20px;
    }
    
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }
    
    /* Animation pour les graphiques */
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .chart-animate {
        animation: slideInLeft 0.8s ease-out forwards;
        opacity: 0;
    }
    
    .chart-1 { animation-delay: 0.5s; }
    .chart-2 { animation-delay: 0.7s; }
</style>
@endsection