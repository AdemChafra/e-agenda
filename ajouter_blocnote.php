<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['id_enseignant'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = mysqli_real_escape_string($conn, $_POST['titre']);
    $id_enseignant = $_SESSION['id_enseignant'];
    $date_maj = date('Y-m-d');

    // Ajouter le bloc-note dans la base de données
    $sql = "INSERT INTO blocnotes (id_enseignant, titre, date_maj) VALUES ('$id_enseignant', '$titre', '$date_maj')";
    if (mysqli_query($conn, $sql)) {
        header('Location: blocnotes.php');
        exit();
    } else {
        echo "Erreur: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Bloc-note</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>📝 Ajouter un Bloc-note</h1>
    <form method="POST">
        <label for="titre">Titre du Bloc-note</label>
        <input type="text" id="titre" name="titre" required>

        <button type="submit">Ajouter</button>
    </form>
    <a href="blocnotes.php" class="btn">Retour à mes Bloc-notes</a>
</body>
</html>
