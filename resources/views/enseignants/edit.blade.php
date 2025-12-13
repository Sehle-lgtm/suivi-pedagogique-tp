<!DOCTYPE html>
<html>
<head>
    <title>Modifier l'enseignant</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 500px;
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
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #34495e;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background-color: #2ecc71;
            color: white;
        }
        .btn-secondary {
            background-color: #95a5a6;
            color: white;
            margin-left: 10px;
        }
        .form-actions {
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Modifier l'enseignant</h1>

        @if ($errors->any())
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('enseignants.update', $enseignant->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="matricule">Matricule :</label>
                <input type="text" id="matricule" name="matricule"
                       value="{{ old('matricule', $enseignant->matricule) }}" required>
            </div>

            <div class="form-group">
                <label for="nom">Nom :</label>
                <input type="text" id="nom" name="nom"
                       value="{{ old('nom', $enseignant->nom) }}" required>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom :</label>
                <input type="text" id="prenom" name="prenom"
                       value="{{ old('prenom', $enseignant->prenom) }}" required>
            </div>

            <div class="form-group">
                <label for="specialite">Spécialité :</label>
                <input type="text" id="specialite" name="specialite"
                       value="{{ old('specialite', $enseignant->specialite) }}" required>
            </div>

            <div class="form-group">
                <label for="date_embauche">Date d'embauche :</label>
                <input type="date" id="date_embauche" name="date_embauche"
                       value="{{ old('date_embauche', $enseignant->date_embauche) }}" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Mettre à jour
                </button>
                <a href="{{ route('enseignants.show', $enseignant->id) }}" class="btn btn-secondary">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</body>
</html>
