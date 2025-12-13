
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Enseignants</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }

        .btn-add {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .btn-add:hover {
            background-color: #45a049;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th {
            background-color: #4e54c8;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 0.9em;
        }

        .badge-info {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        .badge-success {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .nav-links {
            text-align: center;
            margin-top: 30px;
        }

        .nav-links a {
            color: #4e54c8;
            text-decoration: none;
            margin: 0 15px;
        }
    </style>
</head>
<body>
    <h1>📚 Liste des Enseignants</h1>

    <div style="text-align: center;">
        <a href="#" class="btn-add">➕ Ajouter un enseignant</a>
    </div>

    @if(isset($enseignants) && $enseignants->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Spécialité</th>
                    <th>Date d'embauche</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enseignants as $enseignant)
                <tr>
                    <td><strong>#{{ $enseignant->id }}</strong></td>
                    <td>
                        <span class="badge badge-info">{{ $enseignant->matricule }}</span>
                    </td>
                    <td>{{ $enseignant->nom }}</td>
                    <td>{{ $enseignant->prenom }}</td>
                    <td>
                        <span class="badge badge-success">{{ $enseignant->specialite }}</span>
                    </td>
                    <td>{{ date('d/m/Y', strtotime($enseignant->date_embauche)) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p style="text-align: center; margin-top: 20px; color: #666;">
            Total: <strong>{{ $enseignants->count() }}</strong> enseignant(s)
        </p>
    @else
        <div class="empty-state">
            <h3>Aucun enseignant trouvé</h3>
            <p>La liste des enseignants est vide pour le moment.</p>
        </div>
    @endif

    <div class="nav-links">
        <a href="/etudiants">👨‍🎓 Voir les étudiants</a> |
        <a href="/">🏠 Accueil</a>
    </div>
</body>
</html>

