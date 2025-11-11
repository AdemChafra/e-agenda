<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['id_enseignant'])) {
    header('Location: login.php');
    exit();
}

$id_enseignant = $_SESSION['id_enseignant'];

// Récupérer ou créer le bloc_note
$bloc_sql = "SELECT id_bloc_note FROM blocnotes WHERE id_enseignant = '$id_enseignant'";
$bloc_res = mysqli_query($conn, $bloc_sql);
$bloc = mysqli_fetch_assoc($bloc_res);

if (!$bloc) {
    mysqli_query($conn, "INSERT INTO blocnotes (id_enseignant, date_maj) VALUES ('$id_enseignant', CURDATE())");
    $bloc_id = mysqli_insert_id($conn);
} else {
    $bloc_id = $bloc['id_bloc_note'];
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = mysqli_real_escape_string($conn, $_POST['titre']);
    $contenu = mysqli_real_escape_string($conn, $_POST['contenu']);

    if (!empty($titre) && !empty($contenu)) {
        $sql = "INSERT INTO notes (id_bloc_note, titre, contenu, date_creation, date_maj)
                VALUES ('$bloc_id', '$titre', '$contenu', CURDATE(), CURDATE())";
        mysqli_query($conn, $sql);
        mysqli_query($conn, "UPDATE blocnotes SET date_maj = CURDATE() WHERE id_bloc_note = '$bloc_id'");
        header('Location: blocnotes.php');
        exit();
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une note</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eef1f6;
            margin: 0;
        }

        header {
            background: #4a90e2;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
        }

        .container {
            max-width: 700px;
            background: white;
            margin: 40px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 12px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        textarea {
            height: 150px;
            resize: vertical;
        }

        .btn {
            background: #4a90e2;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #357ABD;
        }

        .erreur {
            color: red;
            margin-bottom: 15px;
        }

        a.retour {
            display: inline-block;
            margin-top: 20px;
            color: #4a90e2;
            text-decoration: none;
        }
    </style>
</head>
<body>

<header>➕ Ajouter une note</header>

<div class="container">
    <?php if ($erreur): ?>
        <div class="erreur"><?= $erreur ?></div>
    <?php endif; ?>
    
    <form method="post">
        <label for="titre">Titre</label>
        <input type="text" name="titre" id="titre" required>

        <label for="contenu">Contenu</label>
        <textarea name="contenu" id="contenu" required></textarea>

        <button type="submit" class="btn">Enregistrer</button>
    </form>

    <a href="blocnotes.php" class="retour">← Retour</a>
</div>

</body>
</html>
