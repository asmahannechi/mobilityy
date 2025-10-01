<!DOCTYPE html>
<html lang="fr">
    

   

    

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Réclamations</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
        :root {
            --gold: #D4AF37;
            --dark-gold: #B8860B;
            --deep-navy: #0F172A;
            --light-navy: #1E293B;
            --cream: #FEFBF6;
            --light-gray: #F8FAFC;
            --light-bg: #F9FAFB;
            --card-bg: #FFFFFF;
            --text-dark: #1E293B;
            --text-medium: #475569;
            --text-light: #64748B;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--light-bg); color: var(--text-dark); min-height: 100vh; padding: 2rem 1rem; }
        .luxury-container { max-width: 1200px; margin: 0 auto; }
        .header-section { text-align: center; margin-bottom: 3rem; position: relative; padding: 2rem 0; }
        .header-section::before, .header-section::after { content: '✦'; position: absolute; color: var(--gold); font-size: 1.5rem; top: 50%; transform: translateY(-50%); }
        .header-section::before { left: 20%; }
        .header-section::after { right: 20%; }
        .header-section {
    margin-top: 100px; /* espace au-dessus */
}
        .page-title { font-family: 'Playfair Display', serif; font-size: 3.5rem; font-weight: 700; background: linear-gradient(135deg, var(--gold) 0%, var(--dark-gold) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 1rem; letter-spacing: 1px; }
        .page-subtitle { font-size: 1.2rem; color: var(--text-medium); font-weight: 300; letter-spacing: 1px; }
        .success-message { background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(22, 163, 74, 0.1) 100%); border: 1px solid rgba(34, 197, 94, 0.3); color: #065F46; padding: 1.2rem 1.5rem; border-radius: 12px; margin-bottom: 2.5rem; display: flex; align-items: center; backdrop-filter: blur(10px); animation: shimmer 3s infinite; border-left: 4px solid #10B981; }
        .success-message i { margin-right: 12px; font-size: 1.5rem; color: #10B981; }
        .btn-luxury { background: linear-gradient(135deg, var(--gold) 0%, var(--dark-gold) 100%); color: white; padding: 1rem 2rem; border-radius: 50px; font-weight: 600; display: inline-flex; align-items: center; transition: all 0.4s ease; box-shadow: 0 10px 20px rgba(212, 175, 55, 0.2); margin-bottom: 3rem; position: relative; overflow: hidden; letter-spacing: 0.5px; text-decoration: none; }
        .btn-luxury::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent); transition: left 0.7s; }
        .btn-luxury:hover::before { left: 100%; }
        .btn-luxury:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(212, 175, 55, 0.3); color: white; }
        .btn-luxury i { margin-right: 10px; font-size: 1.1rem; }
        .reclamations-grid { display: grid; grid-template-columns: 1fr; gap: 2rem; }
        @media (min-width: 768px) { .reclamations-grid { grid-template-columns: repeat(2, 1fr); } }
        .reclamation-card { background: var(--card-bg); border-radius: 20px; padding: 2rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: all 0.4s ease; position: relative; overflow: hidden; border: 1px solid rgba(212, 175, 55, 0.2); }
        .reclamation-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(212, 175, 55, 0.05) 0%, transparent 100%); opacity: 0; transition: opacity 0.4s ease; }
        .reclamation-card:hover::before { opacity: 1; }
        .reclamation-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-color: rgba(212, 175, 55, 0.4); }
        .card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; position: relative; z-index: 2; }
        .card-title { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 600; color: var(--gold); margin: 0; flex: 1; margin-right: 1rem; line-height: 1.4; }
        .card-date { color: var(--text-light); font-size: 0.9rem; background: rgba(212, 175, 55, 0.05); padding: 0.5rem 1rem; border-radius: 30px; white-space: nowrap; border: 1px solid rgba(212, 175, 55, 0.2); }
        .card-date i { margin-right: 5px; color: var(--gold); }
        .card-message { color: var(--text-medium); line-height: 1.7; margin-bottom: 2rem; position: relative; z-index: 2; font-size: 1.05rem; }
        .card-actions { display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 2; }
        .btn-edit { background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%); color: #1D4ED8; padding: 0.7rem 1.5rem; border-radius: 50px; font-weight: 500; display: inline-flex; align-items: center; transition: all 0.4s ease; border: 1px solid rgba(59, 130, 246, 0.3); text-decoration: none; }
        .btn-edit:hover { background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, rgba(37, 99, 235, 0.2) 100%); color: #1E40AF; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(59, 130, 246, 0.1); }
        .btn-edit i { margin-right: 8px; }
        .btn-delete { background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(220, 38, 38, 0.1) 100%); color: #DC2626; padding: 0.7rem 1.5rem; border-radius: 50px; font-weight: 500; display: inline-flex; align-items: center; transition: all 0.4s ease; border: 1px solid rgba(239, 68, 68, 0.3); cursor: pointer; font-family: inherit; font-size: inherit; }
        .btn-delete:hover { background: linear-gradient(135deg, rgba(239, 68, 68, 0.2) 0%, rgba(220, 38, 38, 0.2) 100%); color: #B91C1C; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(239, 68, 68, 0.1); }
        .btn-delete i { margin-right: 8px; }
        .empty-state { text-align: center; padding: 4rem 2rem; background: var(--card-bg); border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: 1px solid rgba(212, 175, 55, 0.2); grid-column: 1 / -1; }
        .empty-icon { font-size: 5rem; color: var(--gold); margin-bottom: 1.5rem; opacity: 0.7; }
        .empty-title { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--gold); margin-bottom: 1rem; }
        .empty-text { color: var(--text-light); font-size: 1.2rem; margin-bottom: 2rem; max-width: 500px; margin-left: auto; margin-right: auto; line-height: 1.6; }
        .pagination { display: flex; justify-content: center; margin-top: 3rem; }
        .pagination a, .pagination span { padding: 0.7rem 1.2rem; margin: 0 0.3rem; border-radius: 50px; color: var(--text-light); font-weight: 500; transition: all 0.3s ease; background: white; border: 1px solid rgba(212, 175, 55, 0.2); text-decoration: none; }
        .pagination a:hover { background: rgba(212, 175, 55, 0.1); color: var(--gold); border-color: rgba(212, 175, 55, 0.4); }
        .pagination .active { background: linear-gradient(135deg, var(--gold) 0%, var(--dark-gold) 100%); color: white; border-color: var(--gold); }
        @keyframes shimmer { 0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); } 70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); } 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); } }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }
        .floating { animation: float 6s ease-in-out infinite; }
        .fade-in { opacity: 0; transform: translateY(30px); animation: fadeInUp 0.8s ease forwards; }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }
        .stagger-4 { animation-delay: 0.4s; }
        .delete-form { display: inline; }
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



<div class="luxury-container">
    <div class="header-section">
        <h1 class="page-title">Mes Réclamations</h1>
        <p class="page-subtitle">Gérez vos réclamations avec élégance</p>
    </div>

    @if(session('success'))
    <div class="success-message fade-in">
        <i class="fas fa-gem"></i>
        {{ session('success') }}
    </div>
    @endif

    <a href="{{ route('reclamations.create') }}" class="btn-luxury floating">
        <i class="fas fa-plus-circle"></i> Nouvelle Réclamation
    </a>

    <div class="reclamations-grid">
        @forelse($reclamations as $reclamation)
        <div class="reclamation-card fade-in stagger-{{ $loop->iteration }}">
            <div class="card-header">
                <h3 class="card-title">{{ $reclamation->title }}</h3>
                <span class="card-date"><i class="far fa-clock"></i> {{ $reclamation->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <p class="card-message">{{ $reclamation->message }}</p>
            <div class="card-actions">
                <a href="{{ route('reclamations.edit', $reclamation->id) }}" class="btn-edit"><i class="fas fa-pen-fancy"></i> Modifier</a>
                <form action="{{ route('reclamations.destroy', $reclamation->id) }}" method="POST" class="delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette réclamation ?')">
                        <i class="fas fa-trash-alt"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="empty-state col-span-2">
            <i class="empty-icon fas fa-inbox"></i>
            <h2 class="empty-title">Aucune réclamation</h2>
            <p class="empty-text">Vous n'avez encore créé aucune réclamation. Cliquez sur "Nouvelle Réclamation" pour en ajouter une.</p>
        </div>
        @endforelse
    </div>

    <div class="pagination">
        {{ $reclamations->links() }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.reclamation-card');
    cards.forEach((card, index) => { card.style.animationDelay = `${index * 0.1}s`; });

    const successMessage = document.querySelector('.success-message');
    if(successMessage){
        setTimeout(()=>{ successMessage.style.transition='opacity 0.5s ease'; successMessage.style.opacity='0';
        setTimeout(()=>{ successMessage.style.display='none'; },500); },5000);
    }

    const deleteForms = document.querySelectorAll('.delete-form');
    deleteForms.forEach(form=>{
        form.addEventListener('submit', function(e){
            e.preventDefault();
            if(!confirm('Êtes-vous sûr de vouloir supprimer cette réclamation ?')) return;
            const button = this.querySelector('.btn-delete');
            const card = this.closest('.reclamation-card');
            button.innerHTML='<i class="fas fa-spinner fa-spin"></i> Suppression...';
            button.style.opacity='0.7';
            card.style.transition='all 0.5s ease';
            card.style.opacity='0';
            card.style.transform='translateY(20px)';
            setTimeout(()=>{ card.style.display='none'; this.submit(); },500);
        });
    });
});
</script>
</body>
</html>
