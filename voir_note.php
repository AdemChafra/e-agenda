<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['id_enseignant']) || !isset($_GET['id'])) {
    header('Location: login.php');
    exit();
}

$id_note = intval($_GET['id']);
$id_enseignant = $_SESSION['id_enseignant'];

$sql = "SELECT n.titre, n.contenu, n.date_creation, n.date_maj
        FROM notes n
        JOIN blocnotes b ON n.id_bloc_note = b.id_bloc_note
        WHERE n.id_note = $id_note AND b.id_enseignant = '$id_enseignant'";
$res = mysqli_query($conn, $sql);
$note = mysqli_fetch_assoc($res);

if (!$note) {
    echo "Note introuvable.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($note['titre']) ?></title>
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
            max-width: 800px;
            background: white;
            margin: 40px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 12px rgba(0,0,0,0.1);
        }

        h2 {
            margin-top: 0;
            color: #2c3e50;
        }

        .dates {
            color: #777;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .contenu {
            white-space: pre-wrap;
            font-size: 16px;
            color: #333;
            line-height: 1.6;
        }

        a.retour {
            display: inline-block;
            margin-top: 30px;
            background: #4a90e2;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            transition: background 0.3s;
        }

        a.retour:hover {
            background: #357ABD;
        }
    </style>
</head>
<body>

<header>📄 Détail de la note</header>

<div class="container">
    <h2><?= htmlspecialchars($note['titre']) ?></h2>
    <div class="dates">
        🕒 Créée le : <?= htmlspecialchars($note['date_creation']) ?> <br>
        🔄 Mise à jour : <?= htmlspecialchars($note['date_maj']) ?>
    </div>
    <div class="contenu"><?= nl2br(htmlspecialchars($note['contenu'])) ?></div>
    <a class="retour" href="blocnotes.php">← Retour à mes notes</a>
</div>

</body>
</html>
