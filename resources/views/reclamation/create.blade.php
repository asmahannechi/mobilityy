<!DOCTYPE html>
<html lang="fr">


    
   
       


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envoyer une réclamation</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4361ee',
                        secondary: '#3a0ca3',
                        success: '#4cc9f0',
                        danger: '#f72585',
                        warning: '#fbbf24',
                        light: '#f8f9fa',
                        dark: '#212529',
                    }
                }
            }
        }
    </script>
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
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .card-hover {
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #4361ee, #3a0ca3);
            color: white;
            transition: all 0.3s ease;
            border-radius: 12px;
            font-weight: 600;
            padding: 0.75rem 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .form-group {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .form-input {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem 1.2rem;
            transition: all 0.3s ease;
            width: 100%;
            background: white;
            font-size: 1rem;
        }
        
        .form-input:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
            transform: translateY(-2px);
        }
        
        .form-label {
            position: absolute;
            top: 1rem;
            left: 1.2rem;
            background: white;
            padding: 0 0.5rem;
            color: #6b7280;
            transition: all 0.3s ease;
            pointer-events: none;
            border-radius: 4px;
        }
        
        .form-group:focus-within .form-label,
        .form-group.filled .form-label {
            top: -0.5rem;
            left: 0.8rem;
            font-size: 0.8rem;
            color: #4361ee;
            font-weight: 500;
        }
        
        .error-message {
            background: linear-gradient(45deg, #fef2f2, #fee2e2);
            border-left: 4px solid #ef4444;
            color: #dc2626;
            border-radius: 8px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            animation: shake 0.5s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .success-message {
            background: linear-gradient(45deg, #f0fdf4, #dcfce7);
            border-left: 4px solid #10b981;
            color: #059669;
            border-radius: 8px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            animation: slideInDown 0.5s ease;
        }
        
        .character-count {
            text-align: right;
            font-size: 0.8rem;
            color: #6b7280;
            margin-top: 0.5rem;
        }
        
        .character-count.warning {
            color: #f59e0b;
        }
        
        .character-count.danger {
            color: #ef4444;
        }
        
        .floating {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .bounce-in {
            animation: bounceIn 0.6s ease;
        }
        
        .typewriter {
            overflow: hidden;
            border-right: 3px solid #4361ee;
            white-space: nowrap;
            margin: 0 auto;
            animation: typing 3.5s steps(40, end), blink-caret 0.75s step-end infinite;
        }
        
        @keyframes typing {
            from { width: 0 }
            to { width: 100% }
        }
        
        @keyframes blink-caret {
            from, to { border-color: transparent }
            50% { border-color: #4361ee }
        }
        
        .glow {
            box-shadow: 0 0 20px rgba(67, 97, 238, 0.3);
        }
        
        .hover-lift {
            transition: transform 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="min-h-screen py-8">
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
                     <li class="nav-item">
                        <a class="nav-link" href="#contact">Réclamation</a>
                    </li>
                    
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



    <div class="max-w-3xl mx-auto px-4" style="margin-top: 100px;">
        <!-- En-tête animé -->
        <div class="text-center mb-8 animate__animated animate__fadeInDown">
            <div class="inline-block p-4 rounded-full bg-white shadow-lg mb-4 pulse">
                <i class="fas fa-headset text-3xl text-primary"></i>
            </div>
            <h1 class="text-4xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent mb-2">
                Service Réclamation
            </h1>
            <p class="text-gray-600">Nous sommes là pour vous aider à résoudre votre problème</p>
        </div>

        <!-- Carte principale -->
        <div class="bg-white rounded-2xl overflow-hidden card-hover animate__animated animate__fadeInUp">
            <!-- En-tête de la carte -->
            <div class="bg-gradient-to-r from-primary to-secondary text-white p-6">
                <div class="flex items-center">
                    <div class="mr-4">
                        <i class="fas fa-comment-dots text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold">Envoyer une réclamation</h2>
                        <p class="opacity-90">Décrivez-nous votre problème en détail</p>
                    </div>
                </div>
            </div>
            
            <!-- Contenu du formulaire -->
            <div class="p-6">
                <!-- Messages d'erreur -->
                @if($errors->any())
                    <div class="error-message animate__animated animate__shakeX">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle mr-3 text-xl"></i>
                            <div>
                                <h3 class="font-semibold">Veuillez corriger les erreurs suivantes :</h3>
                                <ul class="mt-1 ml-4">
                                    @foreach($errors->all() as $error)
                                        <li class="list-disc">- {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Message de succès (si applicable) -->
                @if(session('success'))
                    <div class="success-message">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3 text-xl"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                <form action="{{ route('reclamations.store') }}" method="POST" id="reclamationForm">
                    @csrf

                    <!-- Champ Titre -->
                    <div class="form-group">
                        <input type="text" name="title" id="title" class="form-input" value="{{ old('title') }}" required maxlength="100">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading mr-2"></i>Titre de la réclamation
                        </label>
                        <div class="character-count" id="titleCount">0/100 caractères</div>
                    </div>

                    <!-- Champ Message -->
                    <div class="form-group">
                        <textarea name="message" id="message" rows="6" class="form-input" required maxlength="1000">{{ old('message') }}</textarea>
                        <label for="message" class="form-label">
                            <i class="fas fa-comment-alt mr-2"></i>Description détaillée
                        </label>
                        <div class="character-count" id="messageCount">0/1000 caractères</div>
                    </div>

                    <!-- Indicateur de priorité -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-medium mb-3">
                            <i class="fas fa-flag mr-2"></i>Niveau d'urgence
                        </label>
                        <div class="flex space-x-4">
                            <div class="flex-1 text-center p-3 rounded-lg border-2 border-gray-200 hover-lift cursor-pointer priority-option" data-priority="low">
                                <i class="fas fa-thermometer-empty text-2xl text-green-500 mb-2"></i>
                                <p class="font-medium">Faible</p>
                                <p class="text-sm text-gray-500">Problème mineur</p>
                            </div>
                            <div class="flex-1 text-center p-3 rounded-lg border-2 border-gray-200 hover-lift cursor-pointer priority-option active" data-priority="medium">
                                <i class="fas fa-thermometer-half text-2xl text-yellow-500 mb-2"></i>
                                <p class="font-medium">Moyenne</p>
                                <p class="text-sm text-gray-500">Problème standard</p>
                            </div>
                            <div class="flex-1 text-center p-3 rounded-lg border-2 border-gray-200 hover-lift cursor-pointer priority-option" data-priority="high">
                                <i class="fas fa-thermometer-full text-2xl text-red-500 mb-2"></i>
                                <p class="font-medium">Élevée</p>
                                <p class="text-sm text-gray-500">Problème urgent</p>
                            </div>
                        </div>
                        <input type="hidden" name="priority" id="priority" value="medium">
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-end pt-4 border-t border-gray-200">
                        <button type="reset" class="px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition duration-300 text-center">
                            <i class="fas fa-redo mr-2"></i>Réinitialiser
                        </button>
                        <button type="submit" id="submitButton" class="btn-primary flex items-center justify-center">
                            <i class="fas fa-paper-plane mr-2"></i>Envoyer la réclamation
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Informations supplémentaires -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="bg-white rounded-xl p-5 shadow-md text-center hover-lift animate__animated animate__fadeInLeft">
                <div class="inline-block p-3 rounded-full bg-blue-100 text-blue-600 mb-3">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Réponse rapide</h3>
                <p class="text-gray-600 text-sm mt-1">Nous traitons votre réclamation sous 24-48 heures</p>
            </div>
            
            <div class="bg-white rounded-xl p-5 shadow-md text-center hover-lift animate__animated animate__fadeInUp">
                <div class="inline-block p-3 rounded-full bg-green-100 text-green-600 mb-3">
                    <i class="fas fa-shield-alt text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Confidentialité</h3>
                <p class="text-gray-600 text-sm mt-1">Vos informations sont sécurisées et confidentielles</p>
            </div>
            
            <div class="bg-white rounded-xl p-5 shadow-md text-center hover-lift animate__animated animate__fadeInRight">
                <div class="inline-block p-3 rounded-full bg-purple-100 text-purple-600 mb-3">
                    <i class="fas fa-history text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Suivi en temps réel</h3>
                <p class="text-gray-600 text-sm mt-1">Consultez l'état d'avancement de votre demande</p>
            </div>
        </div>

        <!-- Section d'aide -->
        <div class="mt-8 bg-gradient-to-r from-primary to-secondary rounded-2xl p-6 text-white text-center">
            <h3 class="text-xl font-semibold mb-2">Besoin d'aide immédiate ?</h3>
            <p class="opacity-90 mb-4">Contactez notre service client au</p>
            <div class="inline-flex items-center bg-white text-primary px-4 py-2 rounded-full font-semibold">
                <i class="fas fa-phone-alt mr-2"></i>01 23 45 67 89
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Éléments DOM
            const titleInput = document.getElementById('title');
            const messageInput = document.getElementById('message');
            const titleCount = document.getElementById('titleCount');
            const messageCount = document.getElementById('messageCount');
            const priorityOptions = document.querySelectorAll('.priority-option');
            const priorityInput = document.getElementById('priority');
            const submitButton = document.getElementById('submitButton');
            const reclamationForm = document.getElementById('reclamationForm');
            
            // Compteur de caractères pour le titre
            titleInput.addEventListener('input', function() {
                const count = this.value.length;
                titleCount.textContent = `${count}/100 caractères`;
                
                // Mettre à jour la classe en fonction du nombre de caractères
                updateCountClass(titleCount, count, 100);
                
                // Marquer le champ comme rempli
                if (count > 0) {
                    this.parentElement.classList.add('filled');
                } else {
                    this.parentElement.classList.remove('filled');
                }
            });
            
            // Compteur de caractères pour le message
            messageInput.addEventListener('input', function() {
                const count = this.value.length;
                messageCount.textContent = `${count}/1000 caractères`;
                
                // Mettre à jour la classe en fonction du nombre de caractères
                updateCountClass(messageCount, count, 1000);
                
                // Marquer le champ comme rempli
                if (count > 0) {
                    this.parentElement.classList.add('filled');
                } else {
                    this.parentElement.classList.remove('filled');
                }
            });
            
            // Fonction pour mettre à jour la classe du compteur
            function updateCountClass(element, count, max) {
                element.classList.remove('warning', 'danger');
                
                if (count > max * 0.8) {
                    element.classList.add('danger');
                } else if (count > max * 0.6) {
                    element.classList.add('warning');
                }
            }
            
            // Gestion de la sélection de priorité
            priorityOptions.forEach(option => {
                option.addEventListener('click', function() {
                    // Retirer la classe active de toutes les options
                    priorityOptions.forEach(opt => {
                        opt.classList.remove('active', 'glow');
                        opt.style.borderColor = '#e2e8f0';
                    });
                    
                    // Ajouter la classe active à l'option sélectionnée
                    this.classList.add('active', 'glow');
                    this.style.borderColor = '#4361ee';
                    
                    // Mettre à jour la valeur cachée
                    priorityInput.value = this.getAttribute('data-priority');
                });
            });
            
            // Animation du bouton de soumission
            submitButton.addEventListener('mouseenter', function() {
                this.classList.add('pulse');
            });
            
            submitButton.addEventListener('mouseleave', function() {
                this.classList.remove('pulse');
            });
            
            // Gestionnaire de soumission du formulaire
            reclamationForm.addEventListener('submit', function(e) {
                // Animation de soumission
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Envoi en cours...';
                submitButton.disabled = true;
                
                // Ajouter un délai pour voir l'animation (peut être retiré en production)
                setTimeout(() => {
                    submitButton.innerHTML = '<i class="fas fa-check mr-2"></i>Réclamation envoyée !';
                }, 1500);
            });
            
            // Initialiser les compteurs
            titleInput.dispatchEvent(new Event('input'));
            messageInput.dispatchEvent(new Event('input'));
            
            // Animation des éléments au chargement
            const animatedElements = document.querySelectorAll('.hover-lift');
            animatedElements.forEach((el, index) => {
                el.style.animationDelay = `${index * 0.2}s`;
            });
            
            // Effet de focus automatique sur le premier champ
            setTimeout(() => {
                titleInput.focus();
            }, 500);
        });
    </script>
</body>
</html>