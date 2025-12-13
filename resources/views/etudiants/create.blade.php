<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un étudiant</title>
</head>
<body>

<h1 style="text-align:center;">Ajouter un Étudiant</h1>

<form method="POST" action="{{ route('etudiants.store') }}" style="width:50%; margin:auto;">
    @csrf

    <label>Matricule :</label>
    <input type="text" name="matricule" required class="form-control"><br><br>

    <label>Nom :</label>
    <input type="text" name="nom" required><br><br>

    <label>Prénom :</label>
    <input type="text" name="prenom" required><br><br>

    <label>Filière :</label>
    <input type="text" name="filiere" required><br><br>

    <label>Niveau :</label>
    <input type="text" name="niveau" required><br><br>

    <button type="submit">Enregistrer</button>
</form>

</body>
</html>
