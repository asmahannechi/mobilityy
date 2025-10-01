<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postuler à l'offre</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1;
        }

        .application-container {
            max-width: 800px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            position: relative;
            z-index: 2;
            animation: containerSlide 0.8s cubic-bezier(0.23, 1, 0.32, 1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        @keyframes containerSlide {
            from { 
                transform: translateY(50px) scale(0.95); 
                opacity: 0; 
            }
            to { 
                transform: translateY(0) scale(1); 
                opacity: 1; 
            }
        }

        .header-section {
            background: linear-gradient(135deg, #8a2be2 0%, #6a4c93 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 15s infinite linear;
        }

        @keyframes pulse {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .offer-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            position: relative;
            animation: titleGlow 3s ease-in-out infinite alternate;
        }

        @keyframes titleGlow {
            from { text-shadow: 0 0 10px rgba(255, 255, 255, 0.5); }
            to { text-shadow: 0 0 20px rgba(255, 255, 255, 0.8); }
        }

        .offer-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 300;
            position: relative;
        }

        .content-section {
            padding: 40px;
        }

        .offer-description {
            color: #6a5a8c;
            line-height: 1.7;
            margin-bottom: 30px;
            font-size: 1.1rem;
            background: rgba(245, 240, 255, 0.5);
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #8a2be2;
            animation: fadeIn 1s ease-out 0.3s both;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .application-form {
            animation: formSlide 0.8s ease-out 0.5s both;
        }

        @keyframes formSlide {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-group {
            margin-bottom: 30px;
            position: relative;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            color: #4a2c6d;
            margin-bottom: 12px;
        }

        .form-label i {
            color: #8a2be2;
            font-size: 1.3rem;
        }

        .file-input-container {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px dashed #c3b3e5;
            border-radius: 12px;
            background: rgba(245, 240, 255, 0.5);
            font-size: 1rem;
            color: #6a5a8c;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-input:hover {
            border-color: #8a2be2;
            background: rgba(245, 240, 255, 0.8);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(138, 43, 226, 0.1);
        }

        .file-input:focus {
            outline: none;
            border-color: #8a2be2;
            box-shadow: 0 0 0 3px rgba(138, 43, 226, 0.2);
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
            color: #8a7fa8;
            font-size: 0.9rem;
        }

        .submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 32px;
            background: linear-gradient(135deg, #8ac926 0%, #6a994e 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            box-shadow: 0 5px 15px rgba(138, 201, 38, 0.3);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 25px rgba(138, 201, 38, 0.4);
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:active {
            transform: translateY(0) scale(0.98);
        }

        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 1;
        }

        .floating-element {
            position: absolute;
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite linear;
        }

        .floating-element:nth-child(1) {
            top: 10%;
            left: 5%;
            width: 40px;
            height: 40px;
            animation-delay: 0s;
            background: rgba(138, 43, 226, 0.1);
        }

        .floating-element:nth-child(2) {
            top: 70%;
            right: 10%;
            width: 70px;
            height: 70px;
            animation-delay: -5s;
            background: rgba(106, 76, 147, 0.1);
        }

        .floating-element:nth-child(3) {
            top: 40%;
            left: 15%;
            width: 50px;
            height: 50px;
            animation-delay: -10s;
            background: rgba(154, 119, 230, 0.1);
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }

        .success-message {
            background: linear-gradient(135deg, #8ac926 0%, #6a994e 100%);
            color: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 5px 15px rgba(138, 201, 38, 0.3);
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @media (max-width: 768px) {
            .application-container {
                margin: 20px;
            }
            
            .header-section {
                padding: 30px 20px;
            }
            
            .offer-title {
                font-size: 2rem;
            }
            
            .content-section {
                padding: 30px 20px;
            }
        }

        /* Animation pour le fichier sélectionné */
        .file-selected {
            animation: filePulse 0.5s ease-out;
        }

        @keyframes filePulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <div id="particles-js"></div>
    <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>
    
    <div class="application-container">
        <div class="header-section">
            <h1 class="offer-title">Postuler à l'offre</h1>
            <p class="offer-subtitle">Rejoignez notre équipe exceptionnelle</p>
        </div>

        <div class="content-section">
            <div class="offer-description">
                <i class="fas fa-info-circle"></i> {{ $offer->description }}
            </div>

            <form action="{{ route('offers.apply', $offer->id) }}" method="POST" enctype="multipart/form-data" class="application-form">
                @csrf

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-file-pdf"></i>
                        Télécharger votre CV (PDF uniquement)
                    </label>
                    <div class="file-input-container">
                        <input type="file" name="cv" accept="application/pdf" class="file-input" required>
                    </div>
                    <div class="file-info">
                        <i class="fas fa-info-circle"></i>
                        Format accepté: PDF (max. 5MB)
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i>
                    Envoyer la candidature
                </button>
            </form>
        </div>
    </div>

    <script>
        // Configuration des particules en arrière-plan
        particlesJS('particles-js', {
            particles: {
                number: { value: 30, density: { enable: true, value_area: 800 } },
                color: { value: "#8a2be2" },
                shape: { type: "circle" },
                opacity: { value: 0.3, random: true },
                size: { value: 3, random: true },
                line_linked: {
                    enable: true,
                    distance: 150,
                    color: "#8a2be2",
                    opacity: 0.2,
                    width: 1
                },
                move: {
                    enable: true,
                    speed: 2,
                    direction: "none",
                    random: true,
                    straight: false,
                    out_mode: "out",
                    bounce: false
                }
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    onhover: { enable: true, mode: "repulse" },
                    onclick: { enable: true, mode: "push" },
                    resize: true
                }
            }
        });

        // Animation pour le fichier sélectionné
        document.querySelector('input[type="file"]').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                this.classList.add('file-selected');
                setTimeout(() => {
                    this.classList.remove('file-selected');
                }, 500);
            }
        });

        // Animation d'entrée pour les éléments
        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.form-group, .offer-description');
            elements.forEach((el, index) => {
                el.style.animationDelay = `${index * 0.2}s`;
            });
        });
    </script>
</body>
</html>
