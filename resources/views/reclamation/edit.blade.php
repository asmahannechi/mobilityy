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
     

.footer-content {
    display: flex;          
    justify-content: space-between; 
    width: 500%;       /* occupe toute la largeur du footer */
    margin: 100;          /* supprime le centrage pour utiliser toute la largeur */
}

.footer-item {
    flex: 1;                
    text-align: center;      
}


        .footer {
            width: 100vw; /* largeur totale de la fenêtre */
            background: var(--dark);
            color: white;
            
           
            padding: 60px 5%; /* ajuste le padding horizontal */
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
         * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .form-container {
            margin-top: 100px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(50, 50, 93, 0.1), 0 5px 15px rgba(0, 0, 0, 0.07);
            overflow: hidden;
            width: 100%;
            max-width: 600px;
            transform: translateY(0);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .form-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 40px rgba(50, 50, 93, 0.15), 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .form-header {
            background: linear-gradient(90deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 25px 30px;
            position: relative;
            overflow: hidden;
        }
        
        .form-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
        }
        
        .form-title {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 5px;
            position: relative;
            z-index: 2;
        }
        
        .form-subtitle {
            font-size: 0.9rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }
        
        .form-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #4a5568;
            transition: color 0.3s ease;
        }
        
        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f8fafc;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #4f46e5;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        .form-input.error {
            border-color: #ef4444;
        }
        
        .error-message {
            color: #ef4444;
            font-size: 0.85rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .error-message::before {
            content: '⚠';
            margin-right: 5px;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-primary {
            background: linear-gradient(90deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(79, 70, 229, 0.3);
        }
        
        .btn-secondary {
            background: #f1f5f9;
            color: #64748b;
            margin-left: 10px;
        }
        
        .btn-secondary:hover {
            background: #e2e8f0;
            transform: translateY(-2px);
        }
        
        .char-count {
            text-align: right;
            font-size: 0.8rem;
            color: #94a3b8;
            margin-top: 5px;
        }
        
        .char-count.warning {
            color: #f59e0b;
        }
        
        .char-count.error {
            color: #ef4444;
        }
        
        .floating-label {
            position: absolute;
            top: 12px;
            left: 15px;
            color: #94a3b8;
            pointer-events: none;
            transition: all 0.3s ease;
            background: white;
            padding: 0 5px;
        }
        
        .form-input:focus + .floating-label,
        .form-input:not(:placeholder-shown) + .floating-label {
            top: -10px;
            left: 10px;
            font-size: 0.8rem;
            color: #4f46e5;
            font-weight: 500;
        }
        
        .success-message {
            background: #10b981;
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @media (max-width: 640px) {
            .form-header {
                padding: 20px;
            }
            
            .form-body {
                padding: 20px;
            }
            
            .btn {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .btn-secondary {
                margin-left: 0;
            }
        }
    </style>






    
    <title>Modifier la réclamation</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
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




    <div class="form-container">
        <div class="form-header">
            <h1 class="form-title">Modifier la réclamation</h1>
            <p class="form-subtitle">Mettez à jour les détails de votre réclamation</p>
        </div>
        
        <div class="form-body">
            <div class="success-message" id="successMessage">
                Votre réclamation a été modifiée avec succès !
            </div>
            
            <form id="reclamationForm" action="{{ route('reclamations.update', $reclamation->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label class="form-label" for="title">Titre</label>
                    <input type="text" 
                           name="title" 
                           id="title" 
                           class="form-input" 
                           placeholder=" "
                           value="{{ old('title', $reclamation->title) }}"
                           maxlength="100">
                    <span class="floating-label">Entrez le titre de votre réclamation</span>
                    <div class="char-count" id="titleCharCount">0/100</div>
                    @error('title')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="message">Message</label>
                    <textarea name="message" 
                              id="message" 
                              class="form-input" 
                              rows="5" 
                              placeholder=" "
                              maxlength="1000">{{ old('message', $reclamation->message) }}</textarea>
                    <span class="floating-label">Décrivez votre réclamation en détail</span>
                    <div class="char-count" id="messageCharCount">0/1000</div>
                    @error('message')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex flex-wrap mt-8">
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        Modifier la réclamation
                    </button>
                    <a href="{{ route('reclamations.index') }}" class="btn btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Compteur de caractères pour le titre
        const titleInput = document.getElementById('title');
        const titleCharCount = document.getElementById('titleCharCount');
        
        titleInput.addEventListener('input', function() {
            const count = this.value.length;
            titleCharCount.textContent = `${count}/100`;
            
            if (count > 80) {
                titleCharCount.classList.add('warning');
                titleCharCount.classList.remove('error');
            } else if (count > 95) {
                titleCharCount.classList.remove('warning');
                titleCharCount.classList.add('error');
            } else {
                titleCharCount.classList.remove('warning', 'error');
            }
        });
        
        // Définir la valeur initiale du compteur de titre
        titleCharCount.textContent = `${titleInput.value.length}/100`;
        
        // Compteur de caractères pour le message
        const messageInput = document.getElementById('message');
        const messageCharCount = document.getElementById('messageCharCount');
        
        messageInput.addEventListener('input', function() {
            const count = this.value.length;
            messageCharCount.textContent = `${count}/1000`;
            
            if (count > 800) {
                messageCharCount.classList.add('warning');
                messageCharCount.classList.remove('error');
            } else if (count > 950) {
                messageCharCount.classList.remove('warning');
                messageCharCount.classList.add('error');
            } else {
                messageCharCount.classList.remove('warning', 'error');
            }
        });
        
        // Définir la valeur initiale du compteur de message
        messageCharCount.textContent = `${messageInput.value.length}/1000`;
        
        // Animation d'entrée des champs
        document.querySelectorAll('.form-group').forEach((group, index) => {
            group.style.opacity = '0';
            group.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                group.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                group.style.opacity = '1';
                group.style.transform = 'translateY(0)';
            }, index * 100);
        });
        
        // Gestion de la soumission du formulaire avec redirection
        document.getElementById('reclamationForm').addEventListener('submit', function(e) {
            // Si vous voulez ajouter une animation avant la redirection
            // e.preventDefault();
            
            // Afficher un message de succès (optionnel)
            const successMessage = document.getElementById('successMessage');
            successMessage.style.display = 'block';
            
            // Si vous voulez une animation avant la redirection, décommentez ceci :
            /*
            e.preventDefault();
            
            // Animation de succès
            this.style.opacity = '0.7';
            this.style.pointerEvents = 'none';
            
            // Redirection après 2 secondes
            setTimeout(() => {
                this.submit();
            }, 2000);
            */
        });
        
        // Effet de focus amélioré pour les inputs
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.querySelector('.form-label').style.color = '#4f46e5';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.querySelector('.form-label').style.color = '#4a5568';
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>


</html>





