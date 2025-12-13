<!DOCTYPE html>
<html>
<head>
    <title>Liste des étudiants</title>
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
    </style>
</head>
<body>

<h1 style="text-align:center;">Liste des Étudiants</h1>

<a href="{{ route('etudiants.create') }}">Ajouter un étudiant</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Matricule</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Filière</th>
            <th>Niveau</th>
        </tr>
    </thead>
    <tbody>
        @foreach($etudiants as $etudiant)
        <tr>
            <td>{{ $etudiant->id }}</td>
            <td>{{ $etudiant->matricule }}</td>
            <td>{{ $etudiant->nom }}</td>
            <td>{{ $etudiant->prenom }}</td>
            <td>{{ $etudiant->filiere }}</td>
            <td>{{ $etudiant->niveau }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
