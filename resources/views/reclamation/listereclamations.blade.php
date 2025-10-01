<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Réclamations</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f0ff 0%, #e6e1ff 100%);
            min-height: 100vh;
            padding: 0; /* padding supprimé pour éliminer l'espace blanc avant le sidebar */
        }

        .luxury-container {
            max-width: 1200px;
            margin: 20px auto; /* margin pour garder un petit espace autour du container */
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(106, 76, 147, 0.15);
            overflow: hidden;
            animation: containerSlide 0.8s ease-out;
        }

        @keyframes containerSlide {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .header-section {
            background: linear-gradient(135deg, #8a2be2 0%, #6a4c93 100%);
            color: white;
            padding: 35px 40px;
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
            animation: pulse 8s infinite linear;
        }

        @keyframes pulse {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .page-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .page-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            font-weight: 300;
            position: relative;
        }

        .success-message {
            background: linear-gradient(135deg, #9c7fe6 0%, #6a4c93 100%);
            color: white;
            padding: 18px 25px;
            margin: 25px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 5px 20px rgba(106, 76, 147, 0.3);
            animation: fadeIn 0.5s ease-in-out, slideIn 0.5s ease-out;
            position: relative;
            overflow: hidden;
        }

        .success-message::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        @keyframes slideIn {
            from { transform: translateX(-20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .table-container {
            padding: 25px;
            overflow-x: auto;
        }

        .reclamations-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(106, 76, 147, 0.1);
            animation: tableFadeIn 0.8s ease-out 0.2s both;
        }

        @keyframes tableFadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .reclamations-table th {
            background: linear-gradient(135deg, #9370db 0%, #8a2be2 100%);
            color: white;
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
        }

        .reclamations-table th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: rgba(255, 255, 255, 0.5);
        }

        .reclamations-table td {
            padding: 20px 15px;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .reclamations-table tr {
            transition: all 0.3s ease;
        }

        .reclamations-table tr:nth-child(even) {
            background-color: #faf9ff;
        }

        .reclamations-table tr:hover {
            background-color: #f5f0ff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(138, 43, 226, 0.1);
        }

        .reclamations-table tr:hover td {
            padding: 22px 15px;
        }

        .card-title {
            font-weight: 600;
            color: #4a2c6d;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .card-date {
            font-size: 0.85rem;
            color: #8a7fa8;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .card-message {
            color: #6a5a8c;
            line-height: 1.5;
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .gold-accent {
            font-weight: 600;
            background: linear-gradient(135deg, #ffd166 0%, #ffb347 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            padding: 5px 0;
        }

        .action-buttons {
            display: flex;
            flex-direction: row;
            gap: 8px;
            flex-wrap: nowrap;
        }

        .btn-edit, .btn-delete {
            padding: 8px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .btn-edit {
            background: linear-gradient(135deg, #8ac926 0%, #6a994e 100%);
            color: white;
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, #7bb42a 0%, #5a8540 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(138, 201, 38, 0.3);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            color: white;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #e55a5a 0%, #d44a42 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(255, 107, 107, 0.3);
        }

        .pagination {
            display: flex;
            justify-content: center;
            padding: 30px 20px;
        }

        .pagination a, .pagination span {
            padding: 10px 18px;
            margin: 0 5px;
            border-radius: 10px;
            text-decoration: none;
            color: #6a4c93;
            font-weight: 500;
            transition: all 0.3s ease;
            background: #f5f0ff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .pagination a:hover {
            background: #6a4c93;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(106, 76, 147, 0.2);
        }

        .pagination .current {
            background: linear-gradient(135deg, #8a2be2 0%, #6a4c93 100%);
            color: white;
            box-shadow: 0 3px 8px rgba(106, 76, 147, 0.3);
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .reclamations-table {
                display: block;
                overflow-x: auto;
            }

            .header-section {
                padding: 25px 20px;
            }

            .page-title {
                font-size: 2.2rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-edit, .btn-delete {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

@extends('layouts.app')

@section('content')
<body>
    <div class="luxury-container">
        <div class="header-section">
            <h1 class="page-title">Gestion des Réclamations</h1>
            <p class="page-subtitle">Acceptez ou refusez les réclamations</p>
        </div>

        @if(session('success'))
            <div class="success-message fade-in">
                <i class="fas fa-gem"></i> {{ session('success') }}
            </div>
        @endif

        <div class="table-container">
            <table class="reclamations-table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Date</th>
                        <th>Message</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reclamations as $reclamation)
                        <tr class="fade-in">
                            <td>
                                <div class="card-title">{{ $reclamation->title }}</div>
                            </td>
                            <td>
                                <span class="card-date">
                                    <i class="far fa-clock"></i>
                                    {{ $reclamation->created_at->format('d/m/Y H:i') }}
                                </span>
                            </td>
                            <td>
                                <p class="card-message">{{ $reclamation->message }}</p>
                            </td>
                            <td>
                                <span class="font-semibold">Statut actuel : <span class="gold-accent">{{ $reclamation->status }}</span></span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <form action="{{ route('reclamations.updateStatus', $reclamation->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="status" value="ACCEPTEE">
                                        <button type="submit" class="btn-edit"><i class="fas fa-check"></i> Accepter</button>
                                    </form>

                                    <form action="{{ route('reclamations.updateStatus', $reclamation->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="status" value="REFUSE">
                                        <button type="submit" class="btn-delete"><i class="fas fa-times"></i> Refuser</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination mt-6">
            {{ $reclamations->links() }}
        </div>
    </div>

    <script>
        // Animation pour les lignes du tableau
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('.reclamations-table tbody tr');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.1}s`;
            });

            // Animation des boutons au survol
            const buttons = document.querySelectorAll('.btn-edit, .btn-delete');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });

                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>
@endsection
