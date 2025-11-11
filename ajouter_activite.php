<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Activité</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7fc;
            color: #333;
        }

        header {
            background-color: #3a7dff;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .form-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .form-container h2 {
            text-align: center;
            color: #3a7dff;
            margin-bottom: 20px;
        }

        .form-container label {
            font-size: 16px;
            color: #333;
            margin-bottom: 10px;
            display: block;
        }

        .form-container input[type="text"],
        .form-container input[type="date"],
        .form-container input[type="time"],
        .form-container select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            background-color: #f9f9f9;
        }

        .form-container input[type="submit"],
        .form-container button {
            background-color: #3a7dff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .form-container input[type="submit"]:hover,
        .form-container button:hover {
            background-color: #2a64c0;
        }

        .form-container .cancel-btn {
            background-color: #e4e7f1;
            color: #333;
            padding: 12px 20px;
            border-radius: 8px;
            margin-top: 10px;
            text-decoration: none;
            display: inline-block;
        }

        .form-container .cancel-btn:hover {
            background-color: #d0d5e6;
        }

    </style>
</head>
<body>

<header>
    Ajouter une Activité
</header>

<div class="form-container">
    <h2>Formulaire d'ajout d'activité</h2>
    <form action="ajouter_activite_action.php" method="post">
        <label for="nom">Nom de l'activité</label>
        <input type="text" id="nom" name="nom_activite" required>

        <label for="type">Type d'activité</label>
        <select id="type" name="type_activite" required>
            <option value="cours">Cours</option>
            <option value="réunion">Réunion</option>
            <option value="atelier">Atelier</option>
        </select>

        <label for="date">Date</label>
        <input type="date" id="date" name="date" required>

        <label for="heure_debut">Heure de début</label>
        <input type="time" id="heure_debut" name="heure_debut" required>

        <label for="heure_fin">Heure de fin</label>
        <input type="time" id="heure_fin" name="heure_fin" required>

        <label for="visibilite">Visibilité</label>
        <select id="visibilite" name="visibilite" required>
            <option value="public">Public</option>
            <option value="partage">Partagé</option>
            <option value="prive">Privé</option>
        </select>

        <input type="submit" value="Ajouter l'activité">
        <a href="mon_agenda.php" class="cancel-btn">Annuler</a>
    </form>
</div>

</body>
</html>
