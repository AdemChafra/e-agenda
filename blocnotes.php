<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['id_enseignant'])) {
    header('Location: login.php');
    exit();
}

$id = $_SESSION['id_enseignant'];

// Récupérer les blocs-notes de l'utilisateur
$sql = "SELECT * FROM blocnotes WHERE id_enseignant = '$id' ORDER BY date_maj DESC";
$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Bloc-notes</title>
    <link rel="icon" href="favicon-16x16.png" type="image/png">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        header {
            background: #6c63ff;
            color: white;
            padding: 20px 0;
            text-align: center;
            font-size: 2em;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        .btn-ajouter {
            display: inline-block;
            background-color: #6c63ff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            margin-bottom: 20px;
            transition: background 0.3s;
        }

        .btn-ajouter:hover {
            background-color: #5146d6;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            padding: 20px;
            margin-bottom: 20px;
        }

        .card h3 {
            margin: 0 0 10px;
            color: #333;
        }

        .card small {
            color: #888;
        }

        .actions {
            margin-top: 10px;
        }

        .actions a {
            margin-right: 15px;
            color: #6c63ff;
            text-decoration: none;
            font-weight: bold;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        .no-notes {
            text-align: center;
            color: #aaa;
            font-size: 18px;
            margin-top: 40px;
        }
        .retour-btn {
    background-color: #4a90e2;
    color: white;
    padding: 12px 24px;
    text-decoration: none;
    border-radius: 30px;
    font-weight: bold;
    display: inline-block;
    margin-bottom: 20px;
    transition: background 0.3s;
}

.retour-btn:hover {
    background-color: #357ABD;
}

    </style>
</head>
<body>
<a href="menu.php" class="retour-btn">🏠 Retour au menu</a>


<header>📝 Mon Bloc-notes</header>

<div class="container">
    <a href="ajouter_note.php" class="btn-ajouter">+ Nouvelle note</a>

    <?php if (mysqli_num_rows($res) > 0): ?>
        <?php while ($bloc = mysqli_fetch_assoc($res)): ?>
            <div class="card">
                <h3>Bloc-note du <?= htmlspecialchars($bloc['date_maj']) ?></h3>
                <?php
                // Récupérer les notes de ce bloc-note
                $id_bloc = $bloc['id_bloc_note'];
                $notes = mysqli_query($conn, "SELECT * FROM notes WHERE id_bloc_note = $id_bloc ORDER BY date_maj DESC");
                ?>
                <?php if (mysqli_num_rows($notes) > 0): ?>
                    <ul>
                        <?php while ($note = mysqli_fetch_assoc($notes)): ?>
                            <li>
                                <strong><?= htmlspecialchars($note['titre']) ?></strong>
                                <small> (modifiée le <?= htmlspecialchars($note['date_maj']) ?>)</small>
                                <div class="actions">
                                    <a href="voir_note.php?id=<?= $note['id_note'] ?>">Voir</a>
                                    <a href="supprimer_note.php?id=<?= $note['id_note'] ?>" onclick="return confirm('Supprimer cette note ?')">Supprimer</a>
                                </div>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p>Aucune note dans ce bloc.</p>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="no-notes">Vous n'avez encore créé aucun bloc-note.</p>
    <?php endif; ?>
</div>

</body>
</html>
