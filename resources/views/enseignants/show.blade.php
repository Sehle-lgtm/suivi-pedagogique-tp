<!DOCTYPE html>
<html>
<head>
    <title>Détail de l'enseignant</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .card {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        .info {
            margin: 15px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }
        .label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 150px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
        }
        .btn-back {
            background-color: #95a5a6;
            color: white;
        }
        .btn-edit {
            background-color: #f39c12;
            color: white;
        }
        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }
        .actions {
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Détail de l'enseignant</h1>

        <div class="info">
            <span class="label">ID :</span>
            <span>{{ $enseignant->id }}</span>
        </div>

        <div class="info">
            <span class="label">Matricule :</span>
            <span><strong>{{ $enseignant->matricule }}</strong></span>
        </div>

        <div class="info">
            <span class="label">Nom complet :</span>
            <span>{{ $enseignant->prenom }} {{ $enseignant->nom }}</span>
        </div>

        <div class="info">
            <span class="label">Spécialité :</span>
            <span>{{ $enseignant->specialite }}</span>
        </div>

        <div class="info">
            <span class="label">Date d'embauche :</span>
            <span>{{ $enseignant->date_embauche }}</span>
        </div>

        <div class="actions">
            <a href="{{ route('enseignants.index') }}" class="btn btn-back">
                Retour à la liste
            </a>
            <a href="{{ route('enseignants.edit', $enseignant->id) }}" class="btn btn-edit">
                Modifier
            </a>
            <form action="{{ route('enseignants.destroy', $enseignant->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet enseignant ?')">
                    Supprimer
                </button>
            </form>
        </div>
    </div>
</body>
</html>
