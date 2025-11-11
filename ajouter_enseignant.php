<?php
session_start();
include 'conn.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id_enseignant'])) {
    header('Location: login.php');
    exit();
}

$id_enseignant = $_SESSION['id_enseignant'];

// Vérification du rôle de chef de département
$sql_departement = "SELECT id_chef FROM departements WHERE id_chef = '$id_enseignant'";
$result_departement = mysqli_query($conn, $sql_departement);
$row_departement = mysqli_fetch_assoc($result_departement);

// Vérifier si l'enseignant est chef du département
$is_chef = $row_departement ? ($id_enseignant == $row_departement['id_chef']) : false;

// Si l'utilisateur n'est pas chef, rediriger vers une autre page
if (!$is_chef) {
    header('Location: mon_agenda.php');
    exit();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sécurisation des données
    $nom_enseignant = mysqli_real_escape_string($conn, $_POST['nom']);
    $prenom_enseignant = mysqli_real_escape_string($conn, $_POST['prenom']);
    $email_enseignant = mysqli_real_escape_string($conn, $_POST['email']);
    $departement_id = mysqli_real_escape_string($conn, $_POST['departement']);

    // Récupérer le dernier ID d'enseignant
    $sql_last_id = "SELECT MAX(id_enseignant) AS last_id FROM enseignants";
    $result_last_id = mysqli_query($conn, $sql_last_id);
    $row_last_id = mysqli_fetch_assoc($result_last_id);

    // Générer un nouvel ID pour l'enseignant
    $new_id = $row_last_id['last_id'] + 1;

    // Insertion dans la base de données avec un ID manuellement incrémenté
    $sql_insert = "INSERT INTO enseignants (id_enseignant, nom, prenom, email, id_departement)
                   VALUES (?, ?, ?, ?, ?)";

    // Préparation de la requête
    if ($stmt = mysqli_prepare($conn, $sql_insert)) {
        // Lier les paramètres
        mysqli_stmt_bind_param($stmt, "isssi", $new_id, $nom_enseignant, $prenom_enseignant, $email_enseignant, $departement_id);

        // Exécution de la requête
        if (mysqli_stmt_execute($stmt)) {
            $message = "L'enseignant a été ajouté avec succès.";
        } else {
            $message = "Erreur : " . mysqli_error($conn);
        }

        // Fermeture de la requête préparée
        mysqli_stmt_close($stmt);
    } else {
        $message = "Erreur lors de la préparation de la requête : " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Enseignant</title>
    <link rel="icon" href="favicon-16x16.png" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7fb; margin: 0; padding: 0; }
        header { background-color: #4a90e2; padding: 20px; color: white; text-align: center; }
        .contenu { max-width: 800px; margin: 30px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select, button {
            width: 100%; padding: 10px; margin-top: 5px;
            border: 1px solid #ccc; border-radius: 5px;
            font-size: 16px;
        }
        button {
            margin-top: 20px; background-color: #4a90e2; color: white; border: none;
            cursor: pointer;
        }
        button:hover { background-color: #357ab7; }
        p.message { text-align: center; font-weight: bold; color: green; }
        .back-link {
            display: block; text-align: center; margin-top: 20px;
            text-decoration: none; color: #4a90e2; font-weight: bold;
        }
    </style>
</head>
<body>

<header>
    <h1>Ajouter un Enseignant</h1>
</header>

<div style="margin-top: 10px; text-align: center;">
    <a href="mon_departement.php" style="background-color: white; color: #4a90e2; padding: 8px 16px; border-radius: 20px; text-decoration: none; font-weight: bold; border: 2px solid white;">🏠 mon département</a>
</div>

<main class="contenu">
    <h2>Formulaire d'ajout d'enseignant</h2>

    <?php if (isset($message)) echo "<p class='message'>$message</p>"; ?>

    <form method="POST" action="ajouter_enseignant.php">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" required><br><br>

        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" required><br><br>

        <label for="email">Email :</label>
        <input type="email" name="email" required><br><br>

        <label for="departement">Département :</label>
        <select name="departement" required>
            <?php
            // Récupérer les départements pour la liste déroulante
            $sql_departements = "SELECT * FROM departements";
            $result_departements = mysqli_query($conn, $sql_departements);

            while ($departement = mysqli_fetch_assoc($result_departements)) {
                echo "<option value='" . $departement['id_departement'] . "'>" . $departement['nom_departement'] . "</option>";
            }
            ?>
        </select><br><br>

        <button type="submit">Ajouter Enseignant</button>
    </form>
</main>

</body>
</html>
