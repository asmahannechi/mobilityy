<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Mobilité ESPRIT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        :root {
            --primary: #667eea;
            --primary-dark: #5a6fd8;
            --secondary: #764ba2;
            --accent: #f093fb;
            --success: #10b981;
            --light: #f8f9fa;
            --dark: #343a40;
        }
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .register-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 40px 30px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .register-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(180deg); }
        }
        
        .logo {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .register-body {
            padding: 40px 30px;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
            font-size: 0.9rem;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5ee;
            border-radius: 10px;
            background: #fff;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }
        
        .input-icon {
            position: absolute;
            right: 15px;
            top: 38px;
            color: #6c757d;
            transition: color 0.3s ease;
        }
        
        .form-control:focus + .input-icon {
            color: var(--primary);
        }
        
        .select-role {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 10px;
        }
        
        .role-option {
            position: relative;
            cursor: pointer;
        }
        
        .role-option input {
            display: none;
        }
        
        .role-card {
            background: #f8f9fa;
            border: 2px solid #e1e5ee;
            border-radius: 10px;
            padding: 15px 10px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .role-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        
        .role-option input:checked + .role-card {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-color: var(--primary);
        }
        
        .role-icon {
            font-size: 1.5rem;
            margin-bottom: 8px;
            display: block;
        }
        
        .role-name {
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .btn-register {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 10px;
        }
        
        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-register:hover::before {
            left: 100%;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .login-link {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e1e5ee;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .login-link a:hover {
            color: var(--secondary);
            text-decoration: underline;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }
        
        .error-message {
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 5px;
            display: block;
        }
        
        .password-strength {
            margin-top: 5px;
            height: 4px;
            border-radius: 2px;
            background: #e1e5ee;
            overflow: hidden;
            position: relative;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }
        
        .password-strength-weak {
            background: #dc3545;
            width: 33%;
        }
        
        .password-strength-medium {
            background: #ffc107;
            width: 66%;
        }
        
        .password-strength-strong {
            background: #28a745;
            width: 100%;
        }
        
        .password-requirements {
            font-size: 0.75rem;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .requirement {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 2px;
        }
        
        .requirement.met {
            color: var(--success);
        }
        
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: -1;
        }
        
        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float-shapes 20s infinite linear;
        }
        
        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .shape:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 10%;
            animation-delay: -5s;
        }
        
        .shape:nth-child(3) {
            width: 60px;
            height: 60px;
            bottom: 20%;
            left: 20%;
            animation-delay: -10s;
        }
        
        @keyframes float-shapes {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
            100% { transform: translateY(0px) rotate(360deg); }
        }
        
        @media (max-width: 480px) {
            .register-container {
                margin: 10px;
            }
            
            .register-body {
                padding: 30px 20px;
            }
            
            .select-role {
                grid-template-columns: 1fr;
            }
            /* Mettre à jour le grid pour 4 éléments */
.select-role {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-top: 10px;
}

@media (min-width: 768px) {
    .select-role {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (max-width: 480px) {
    .select-role {
        grid-template-columns: 1fr;
    }
}

.role-name {
    font-size: 0.75rem; /* Légèrement plus petit pour accommoder le texte plus long */
    font-weight: 500;
    line-height: 1.2;
}
        }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    
    <div class="register-container">
        <div class="register-header">
            <div class="logo">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2>Créer un compte</h2>
            <p>Rejoignez la plateforme Mobilité ESPRIT</p>
        </div>
        
        <div class="register-body">
            <!-- Session Status -->
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="form-group">
                    <label for="name" class="form-label">Nom complet</label>
                    <input id="name" 
                           class="form-control" 
                           type="text" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           autofocus 
                           autocomplete="name"
                           placeholder="Votre nom complet">
                    <i class="fas fa-user input-icon"></i>
                    
                    @error('name')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email" class="form-label">Adresse Email</label>
                    <input id="email" 
                           class="form-control" 
                           type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autocomplete="email"
                           placeholder="votre@email.com">
                    <i class="fas fa-envelope input-icon"></i>
                    
                    @error('email')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Role Selection -->
                <div class="form-group">
                    <label class="form-label">Type de compte</label>
                    <div class="select-role">
                        <label class="role-option">
                            <input type="radio" name="type" value="student" {{ old('type') == 'student' ? 'checked' : '' }} required>
                            <div class="role-card">
                                <i class="fas fa-graduation-cap role-icon"></i>
                                <div class="role-name">Étudiant</div>
                            </div>
                        </label>
                        
                        <label class="role-option">
                            <input type="radio" name="type" value="school" {{ old('type') == 'school' ? 'checked' : '' }}>
                            <div class="role-card">
                                <i class="fas fa-university role-icon"></i>
                                <div class="role-name">École</div>
                            </div>
                        </label>
                       
                        <label class="role-option">
                            <input type="radio" name="type" value="admin" {{ old('type') == 'admin' ? 'checked' : '' }}>
                            <div class="role-card">
                                <i class="fas fa-user-shield role-icon"></i>
                                <div class="role-name">Responsable</div>
                            </div>
                        </label>
                    </div>
                    
                    @error('type')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input id="password" 
                           class="form-control"
                           type="password"
                           name="password"
                           required 
                           autocomplete="new-password"
                           placeholder="Créez un mot de passe sécurisé">
                    <i class="fas fa-lock input-icon"></i>
                    
                    <div class="password-strength">
                        <div class="password-strength-bar" id="password-strength-bar"></div>
                    </div>
                    
                    <div class="password-requirements">
                        <div class="requirement" id="req-length">
                            <i class="fas fa-circle" style="font-size: 0.5rem;"></i>
                            Au moins 8 caractères
                        </div>
                        <div class="requirement" id="req-uppercase">
                            <i class="fas fa-circle" style="font-size: 0.5rem;"></i>
                            Une lettre majuscule
                        </div>
                        <div class="requirement" id="req-number">
                            <i class="fas fa-circle" style="font-size: 0.5rem;"></i>
                            Un chiffre
                        </div>
                    </div>
                    
                    @error('password')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                    <input id="password_confirmation" 
                           class="form-control"
                           type="password"
                           name="password_confirmation" 
                           required 
                           autocomplete="new-password"
                           placeholder="Confirmez votre mot de passe">
                    <i class="fas fa-lock input-icon"></i>
                    
                    @error('password_confirmation')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus me-2"></i>Créer mon compte
                </button>
            </form>

            <div class="login-link">
                <p>Déjà inscrit ? 
                    <a href="{{ route('login') }}">Se connecter</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Vérification de la force du mot de passe
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('password-strength-bar');
        const reqLength = document.getElementById('req-length');
        const reqUppercase = document.getElementById('req-uppercase');
        const reqNumber = document.getElementById('req-number');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            // Vérifier la longueur
            if (password.length >= 8) {
                strength += 1;
                reqLength.classList.add('met');
            } else {
                reqLength.classList.remove('met');
            }
            
            // Vérifier les majuscules
            if (/[A-Z]/.test(password)) {
                strength += 1;
                reqUppercase.classList.add('met');
            } else {
                reqUppercase.classList.remove('met');
            }
            
            // Vérifier les chiffres
            if (/[0-9]/.test(password)) {
                strength += 1;
                reqNumber.classList.add('met');
            } else {
                reqNumber.classList.remove('met');
            }
            
            // Mettre à jour la barre de force
            strengthBar.className = 'password-strength-bar';
            if (strength === 1) {
                strengthBar.classList.add('password-strength-weak');
            } else if (strength === 2) {
                strengthBar.classList.add('password-strength-medium');
            } else if (strength === 3) {
                strengthBar.classList.add('password-strength-strong');
            }
        });
        
        // Animation pour les inputs
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                if (this.value === '') {
                    this.parentElement.classList.remove('focused');
                }
            });
        });
        
        // Effet de vibration en cas d'erreur
        @if($errors->any())
            document.querySelectorAll('.form-control').forEach(input => {
                input.addEventListener('input', function() {
                    this.style.animation = 'none';
                    setTimeout(() => {
                        this.style.animation = 'vibrate 0.3s ease-in-out';
                    }, 10);
                });
            });
            
            // Ajouter le style d'animation de vibration
            const style = document.createElement('style');
            style.textContent = `
                @keyframes vibrate {
                    0%, 100% { transform: translateX(0); }
                    25% { transform: translateX(-2px); }
                    75% { transform: translateX(2px); }
                }
            `;
            document.head.appendChild(style);
        @endif
    </script>
</body>
</html>