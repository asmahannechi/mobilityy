<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier ma candidature</title>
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
            border-radius: 10px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        .file-upload-area {
            border: 2px dashed #cbd5e0;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            background: #f8fafc;
            cursor: pointer;
        }
        
        .file-upload-area:hover {
            border-color: #4361ee;
            background: #f0f4ff;
        }
        
        .file-upload-area.dragover {
            border-color: #4361ee;
            background: #e6eeff;
            transform: scale(1.02);
        }
        
        .file-icon {
            font-size: 3rem;
            color: #4361ee;
            margin-bottom: 1rem;
        }
        
        .progress-bar {
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
            margin-top: 1rem;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(45deg, #4361ee, #3a0ca3);
            width: 0%;
            transition: width 0.4s ease;
        }
        
        .success-message {
            background: linear-gradient(45deg, #10b981, #059669);
            color: white;
            border-radius: 10px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            animation: slideInDown 0.5s ease;
        }
        
        .form-input {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .form-input:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
        }
        
        .floating-label {
            position: absolute;
            top: 0.75rem;
            left: 1rem;
            background: white;
            padding: 0 0.5rem;
            color: #6b7280;
            transition: all 0.3s ease;
            pointer-events: none;
        }
        
        .form-group:focus-within .floating-label {
            top: -0.5rem;
            left: 0.75rem;
            font-size: 0.75rem;
            color: #4361ee;
            font-weight: 500;
        }
        
        .form-group.filled .floating-label {
            top: -0.5rem;
            left: 0.75rem;
            font-size: 0.75rem;
            color: #4361ee;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .floating {
            animation: float 3s ease-in-out infinite;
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
        
        .slide-in-left {
            animation: slideInLeft 0.5s ease;
        }
        
        .slide-in-right {
            animation: slideInRight 0.5s ease;
        }
    </style>
</head>
<body class="min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4">
        <!-- En-tête animé -->
        <div class="text-center mb-8 animate__animated animate__fadeInDown">
            <div class="inline-block p-4 rounded-full bg-white shadow-lg mb-4 pulse">
                <i class="fas fa-file-edit text-3xl text-primary"></i>
            </div>
            <h1 class="text-4xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                Modifier ma candidature
            </h1>
            <p class="text-gray-600 mt-2">Mettez à jour votre CV pour l'offre</p>
            <div class="mt-4 inline-block px-4 py-2 bg-gradient-to-r from-primary to-secondary text-white rounded-full">
                <i class="fas fa-briefcase mr-2"></i>{{ $application->offer->title }}
            </div>
        </div>

        <!-- Carte principale -->
        <div class="bg-white rounded-2xl overflow-hidden card-hover animate__animated animate__fadeInUp">
            <!-- En-tête de la carte -->
            <div class="bg-gradient-to-r from-primary to-secondary text-white p-6">
                <div class="flex items-center">
                    <div class="mr-4">
                        <i class="fas fa-edit text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold">Mise à jour du CV</h2>
                        <p class="opacity-90">Téléchargez votre nouveau CV au format PDF</p>
                    </div>
                </div>
            </div>
            
            <!-- Contenu du formulaire -->
            <div class="p-6">
                @if(session('success'))
                    <div class="success-message animate__animated animate__slideInDown">
                        <i class="fas fa-check-circle mr-3 text-xl"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('applications.update', $application->id) }}" method="POST" enctype="multipart/form-data" id="applicationForm">
                    @csrf
                    @method('PUT')

                    <!-- Zone de téléchargement de fichier -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-3">CV (PDF)</label>
                        
                        <div class="file-upload-area" id="fileUploadArea">
                            <input type="file" name="cv" id="cvInput" accept="application/pdf" class="hidden">
                            
                            <div class="file-icon floating">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Glissez-déposez votre CV ici</h3>
                            <p class="text-gray-500 mb-4">ou</p>
                            
                            <button type="button" id="browseButton" class="px-4 py-2 bg-primary text-white rounded-lg font-medium hover:bg-secondary transition duration-300">
                                <i class="fas fa-folder-open mr-2"></i>Parcourir les fichiers
                            </button>
                            
                            <p class="text-sm text-gray-400 mt-4">Formats acceptés: PDF (max. 5MB)</p>
                        </div>
                        
                        <!-- Barre de progression -->
                        <div class="progress-bar hidden mt-4" id="progressBar">
                            <div class="progress-fill" id="progressFill"></div>
                        </div>
                        
                        <!-- Aperçu du fichier -->
                        <div id="filePreview" class="hidden mt-4 p-4 bg-green-50 rounded-lg border border-green-200">
                            <div class="flex items-center">
                                <i class="fas fa-file-pdf text-2xl text-green-600 mr-3"></i>
                                <div class="flex-1">
                                    <p class="font-medium text-green-800" id="fileName">fichier.pdf</p>
                                    <p class="text-sm text-green-600" id="fileSize">0 KB</p>
                                </div>
                                <button type="button" id="removeFile" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- CV actuel -->
                        @if($application->cv)
                            <div class="mt-4 p-4 bg-blue-50 rounded-lg border border-blue-200 animate__animated animate__fadeIn">
                                <div class="flex items-center">
                                    <i class="fas fa-file-alt text-2xl text-blue-600 mr-3"></i>
                                    <div class="flex-1">
                                        <p class="font-medium text-blue-800">CV actuel</p>
                                        <a href="{{ asset('storage/cv/' . $application->cv) }}" target="_blank" class="text-blue-600 hover:underline flex items-center">
                                            <i class="fas fa-eye mr-2"></i> Voir le CV actuel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Informations supplémentaires -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="form-group relative">
                            <input type="text" class="form-input" value="{{ $application->offer->company ?? 'Non spécifié' }}" readonly>
                            <label class="floating-label">Entreprise</label>
                        </div>
                        
                        <div class="form-group relative">
                            <input type="text" class="form-input" value="{{ $application->offer->location ?? 'Non spécifié' }}" readonly>
                            <label class="floating-label">Localisation</label>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-end pt-4 border-t border-gray-200">
                        <a href="{{ route('applications.my') }}" class="px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition duration-300 text-center">
                            <i class="fas fa-arrow-left mr-2"></i>Retour
                        </a>
                        <button type="submit" id="submitButton" class="btn-primary flex items-center justify-center">
                            <i class="fas fa-save mr-2"></i>Mettre à jour la candidature
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Informations supplémentaires -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="bg-white rounded-xl p-5 shadow-md text-center slide-in-left">
                <div class="inline-block p-3 rounded-full bg-blue-100 text-blue-600 mb-3">
                    <i class="fas fa-file-alt text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">CV à jour</h3>
                <p class="text-gray-600 text-sm mt-1">Assurez-vous que votre CV reflète vos compétences actuelles</p>
            </div>
            
            <div class="bg-white rounded-xl p-5 shadow-md text-center">
                <div class="inline-block p-3 rounded-full bg-green-100 text-green-600 mb-3">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Format PDF</h3>
                <p class="text-gray-600 text-sm mt-1">Utilisez le format PDF pour une meilleure présentation</p>
            </div>
            
            <div class="bg-white rounded-xl p-5 shadow-md text-center slide-in-right">
                <div class="inline-block p-3 rounded-full bg-purple-100 text-purple-600 mb-3">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Mise à jour immédiate</h3>
                <p class="text-gray-600 text-sm mt-1">Votre candidature sera mise à jour instantanément</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Éléments DOM
            const fileUploadArea = document.getElementById('fileUploadArea');
            const cvInput = document.getElementById('cvInput');
            const browseButton = document.getElementById('browseButton');
            const filePreview = document.getElementById('filePreview');
            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');
            const removeFile = document.getElementById('removeFile');
            const progressBar = document.getElementById('progressBar');
            const progressFill = document.getElementById('progressFill');
            const submitButton = document.getElementById('submitButton');
            const applicationForm = document.getElementById('applicationForm');
            
            // Gestionnaire pour le bouton "Parcourir"
            browseButton.addEventListener('click', function() {
                cvInput.click();
            });
            
            // Gestionnaire pour la sélection de fichier
            cvInput.addEventListener('change', function(e) {
                if (e.target.files.length > 0) {
                    handleFileSelection(e.target.files[0]);
                }
            });
            
            // Gestionnaire pour glisser-déposer
            fileUploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                fileUploadArea.classList.add('dragover');
            });
            
            fileUploadArea.addEventListener('dragleave', function() {
                fileUploadArea.classList.remove('dragover');
            });
            
            fileUploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                fileUploadArea.classList.remove('dragover');
                
                if (e.dataTransfer.files.length > 0) {
                    handleFileSelection(e.dataTransfer.files[0]);
                }
            });
            
            // Gestionnaire pour supprimer le fichier
            removeFile.addEventListener('click', function() {
                cvInput.value = '';
                filePreview.classList.add('hidden');
                progressBar.classList.add('hidden');
            });
            
            // Fonction pour gérer la sélection de fichier
            function handleFileSelection(file) {
                // Vérifier le type de fichier
                if (file.type !== 'application/pdf') {
                    alert('Veuillez sélectionner un fichier PDF.');
                    return;
                }
                
                // Vérifier la taille du fichier (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Le fichier est trop volumineux. Taille maximale: 5MB.');
                    return;
                }
                
                // Afficher l'aperçu du fichier
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                filePreview.classList.remove('hidden');
                
                // Simuler une barre de progression
                progressBar.classList.remove('hidden');
                let progress = 0;
                const interval = setInterval(() => {
                    progress += 5;
                    progressFill.style.width = progress + '%';
                    
                    if (progress >= 100) {
                        clearInterval(interval);
                    }
                }, 50);
            }
            
            // Fonction pour formater la taille du fichier
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }
            
            // Animation du bouton de soumission
            submitButton.addEventListener('mouseenter', function() {
                this.classList.add('pulse');
            });
            
            submitButton.addEventListener('mouseleave', function() {
                this.classList.remove('pulse');
            });
            
            // Gestionnaire de soumission du formulaire
            applicationForm.addEventListener('submit', function(e) {
                // Vérifier si un fichier a été sélectionné
                if (cvInput.files.length === 0) {
                    e.preventDefault();
                    alert('Veuillez sélectionner un fichier CV.');
                    return;
                }
                
                // Animation de soumission
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mise à jour en cours...';
                submitButton.disabled = true;
            });
            
            // Animation des éléments au chargement
            const animatedElements = document.querySelectorAll('.slide-in-left, .slide-in-right');
            animatedElements.forEach((el, index) => {
                el.style.animationDelay = `${index * 0.2}s`;
            });
        });
    </script>
</body>
</html>