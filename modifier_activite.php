<?php
session_start();
include 'conn.php';

// Vérification de la connexion de l'enseignant
if (!isset($_SESSION['id_enseignant'])) {
    header('Location: login.php');
    exit();
}

// Vérifier si l'ID de l'activité est passé dans l'URL
if (!isset($_GET['id'])) {
    header('Location: mon_agenda.php');
    exit();
}

$id = intval($_GET['id']);  // Sécuriser l'ID pour éviter des injections SQL

// Récupérer l'activité
$sql = "SELECT * FROM activites WHERE id_activite = $id";
$result = mysqli_query($conn, $sql);
$activite = mysqli_fetch_assoc($result);

if (!$activite) {
    echo "Activité introuvable.";
    exit();
}

// Mise à jour de l'activité si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sécuriser les entrées de formulaire
    $type_activite = mysqli_real_escape_string($conn, $_POST['type_activite']);
    $nom_activite = mysqli_real_escape_string($conn, $_POST['nom_activite']);
    $date = $_POST['date'];
    $heure_debut = $_POST['heure_debut'];
    $heure_fin = $_POST['heure_fin'];
    $visibilite = $_POST['visibilite'];

    // Requête de mise à jour
    $sql_update = "UPDATE activites SET 
        type_activite = '$type_activite',
        nom_activite = '$nom_activite',
        date = '$date',
        heure_debut = '$heure_debut',
        heure_fin = '$heure_fin',
        visibilite = '$visibilite'
        WHERE id_activite = $id";

    if (mysqli_query($conn, $sql_update)) {
        header('Location: mon_agenda.php');
        exit();
    } else {
        echo "Erreur : " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une activité</title>
    <style>
        /* Global Styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            color: #333;
        }

        h2 {
            text-align: center;
            font-size: 28px;
            margin-top: 50px;
            color: #2c3e50;
        }

        /* Form container */
        form {
            width: 80%;
            max-width: 600px;
            margin: 30px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* Form Inputs */
        input[type="text"], input[type="date"], input[type="time"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            background-color: #f9f9f9;
        }

        input[type="text"]:focus, input[type="date"]:focus, input[type="time"]:focus, select:focus {
            border-color: #3498db;
            background-color: #fff;
            outline: none;
        }

        /* Submit Button */
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: #fff;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button[type="submit"]:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

<h2>Modifier une activité</h2>

<form method="POST">
    <!-- Champ Type d'Activité -->
    <label for="type_activite">Type d'activité :</label>
    <input type="text" id="type_activite" name="type_activite" value="<?php echo htmlspecialchars($activite['type_activite']); ?>" required><br><br>

    <!-- Champ Nom de l'Activité -->
    <label for="nom_activite">Nom de l'activité :</label>
    <input type="text" id="nom_activite" name="nom_activite" value="<?php echo htmlspecialchars($activite['nom_activite']); ?>" required><br><br>

    <!-- Champ Date -->
    <label for="date">Date :</label>
    <input type="date" id="date" name="date" value="<?php echo $activite['date']; ?>" required><br><br>

    <!-- Champ Heure de Début -->
    <label for="heure_debut">Heure de début :</label>
    <input type="time" id="heure_debut" name="heure_debut" value="<?php echo $activite['heure_debut']; ?>" required><br><br>

    <!-- Champ Heure de Fin -->
    <label for="heure_fin">Heure de fin :</label>
    <input type="time" id="heure_fin" name="heure_fin" value="<?php echo $activite['heure_fin']; ?>" required><br><br>

    <!-- Champ Visibilité -->
    <label for="visibilite">Visibilité :</label>
    <select name="visibilite" required>
        <option value="prive" <?php if ($activite['visibilite'] == 'prive') echo 'selected'; ?>>Privé</option>
        <option value="partage" <?php if ($activite['visibilite'] == 'partage') echo 'selected'; ?>>Partagé</option>
        <option value="public" <?php if ($activite['visibilite'] == 'public') echo 'selected'; ?>>Public</option>
    </select><br><br>

    <!-- Bouton Enregistrer -->
    <button type="submit">Enregistrer</button>
</form>

</body>
</html>
