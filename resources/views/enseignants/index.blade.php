<!DOCTYPE html>
<html>
<head>
    <title>Liste des enseignants</title>
    <style>
        table {
            width: 70%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        a {
            display: inline-block;
            margin: 20px;
            padding: 10px 15px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn-green {
            background: #2ecc71;
        }
    </style>
</head>
<body>

<h1 style="text-align:center;">Liste des Enseignants</h1>
<a href="/projet-laravel/public/enseignants/create"
   style="display:inline-block; margin:20px; padding:10px 15px; background:#3498db; color:white; text-decoration:none; border-radius:5px; font-weight:bold;">
    + Ajouter un enseignant
</a>
<a href="{{ route('etudiants.index') }}" class="btn-green">Voir les étudiants</a>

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
            <td>{{ $enseignant->id }}</td>
            <td>{{ $enseignant->matricule }}</td>
            <td>{{ $enseignant->nom }}</td>
            <td>{{ $enseignant->prenom }}</td>
            <td>{{ $enseignant->specialite }}</td>
            <td>{{ $enseignant->date_embauche }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
