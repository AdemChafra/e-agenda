<?php
session_start();
include 'conn.php';

// Vérifier la connexion
if (!isset($_SESSION['id_enseignant'])) {
    header('Location: login.php');
    exit();
}

$id_enseignant = $_SESSION['id_enseignant'];

// Activités à venir
$sql_activites = "
SELECT a.*
FROM activites a
LEFT JOIN partage_agenda p ON a.id_agenda = p.id_agenda
WHERE 
    (a.visibilite = 'public' 
    OR (a.visibilite = 'partage' AND p.id_enseignant_accedant = '$id_enseignant')
    OR (a.visibilite = 'prive' AND a.id_agenda IN (SELECT id_agenda FROM agendas WHERE id_enseignant = '$id_enseignant')))
AND a.date >= CURDATE()
ORDER BY a.date ASC, a.heure_debut ASC
";
$result_activites = mysqli_query($conn, $sql_activites);

// Activités passées
$sql_recent = "
SELECT a.*
FROM activites a
LEFT JOIN partage_agenda p ON a.id_agenda = p.id_agenda
WHERE 
    (a.visibilite = 'public' 
    OR (a.visibilite = 'partage' AND p.id_enseignant_accedant = '$id_enseignant')
    OR (a.visibilite = 'prive' AND a.id_agenda IN (SELECT id_agenda FROM agendas WHERE id_enseignant = '$id_enseignant')))
AND a.date < CURDATE()
ORDER BY a.date DESC, a.heure_debut DESC
";
$result_recent = mysqli_query($conn, $sql_recent);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Agenda</title>
    <link rel="icon" href="favicon-16x16.png" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS intégré -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f7f9fc;
            margin: 0;
            padding: 0;
        }

        header {
            background: #4a90e2;
            padding: 20px 0;
            text-align: center;
            color: white;
            font-size: 2em;
        }

        main.contenu {
            padding: 40px 20px;
            max-width: 1200px;
            margin: auto;
        }

        .section {
            margin-bottom: 60px;
        }

        .titre-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        h2 {
            color: #34495e;
            font-size: 28px;
        }

        .ajouter-btn {
            background-color: #4a90e2;
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }

        .ajouter-btn:hover {
            background-color: #357ABD;
        }

        /* Carte activité */
        .activite-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            padding: 20px;
            position: relative;
            transition: transform 0.3s;
        }

        .activite-card:hover {
            transform: translateY(-5px);
        }

        .activite-info h3 {
            margin-top: 0;
            color: #2c3e50;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        .badge-disponible {
            background: #2ecc71;
            color: white;
        }

        .badge-passee {
            background: #e74c3c;
            color: white;
        }

        /* Menu déroulant */
        .menu-deroulant {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .menu-btn {
            background: none;
            border: none;
            font-size: 24px;
            color: #4a90e2;
            cursor: pointer;
        }

        .menu-options {
            display: none;
            position: absolute;
            right: 0;
            top: 40px;
            background: white;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            min-width: 120px;
        }

        .menu-options a {
            display: block;
            padding: 10px;
            text-decoration: none;
            color: #34495e;
            font-size: 16px;
        }

        .menu-options a:hover {
            background: #f1f1f1;
        }

        .menu-deroulant:hover .menu-options {
            display: block;
        }

        /* Aucun résultat */
        .no-activity {
            text-align: center;
            color: #999;
            font-size: 20px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<header>
    <h1>📅 Mon Agenda</h1>
</header>
<div style="margin-top: 10px; text-align: center;">
    <a href="menu.php" style="background-color: white; color: #4a90e2; padding: 8px 16px; border-radius: 20px; text-decoration: none; font-weight: bold; border: 2px solid white;">🏠 Retour au menu</a>
</div>



<main class="contenu">

    <section class="section">
        <div class="titre-section">
            <h2>Activités à venir</h2>
            <a href="ajouter_activite.php" class="ajouter-btn">+ Ajouter</a>
        </div>

        <?php if (mysqli_num_rows($result_activites) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result_activites)): ?>
                <div class="activite-card">
                    <div class="activite-info">
                        <h3><?php echo htmlspecialchars($row['nom_activite']); ?></h3>
                        <p><strong>Type :</strong> <?php echo htmlspecialchars($row['type_activite']); ?></p>
                        <p><strong>Date :</strong> <?php echo htmlspecialchars($row['date']); ?></p>
                        <p><strong>Heure :</strong> <?php echo htmlspecialchars($row['heure_debut']) . " - " . htmlspecialchars($row['heure_fin']); ?></p>
                        <p><strong>Visibilité :</strong> <?php echo htmlspecialchars($row['visibilite']); ?></p>
                    </div>
                    <div class="activite-actions">
                        <span class="badge badge-disponible">Disponible</span>
                        <div class="menu-deroulant">
                            <button class="menu-btn">☰</button>
                            <div class="menu-options">
                                <a href="modifier_activite.php?id=<?php echo $row['id_activite']; ?>">Modifier</a>
                                <a href="supprimer_activite.php?id=<?php echo $row['id_activite']; ?>" onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-activity">Aucune activité prévue.</p>
        <?php endif; ?>
    </section>

    <section class="section">
        <h2>Activités passées</h2>

        <?php if (mysqli_num_rows($result_recent) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result_recent)): ?>
                <div class="activite-card">
                    <div class="activite-info">
                        <h3><?php echo htmlspecialchars($row['nom_activite']); ?></h3>
                        <p><strong>Type :</strong> <?php echo htmlspecialchars($row['type_activite']); ?></p>
                        <p><strong>Date :</strong> <?php echo htmlspecialchars($row['date']); ?></p>
                        <p><strong>Heure :</strong> <?php echo htmlspecialchars($row['heure_debut']) . " - " . htmlspecialchars($row['heure_fin']); ?></p>
                        <p><strong>Visibilité :</strong> <?php echo htmlspecialchars($row['visibilite']); ?></p>
                    </div>
                    <div class="activite-actions">
                        <span class="badge badge-passee">Passée</span>
                        <div class="menu-deroulant">
                            <button class="menu-btn">☰</button>
                            <div class="menu-options">
                                <a href="modifier_activite.php?id=<?php echo $row['id_activite']; ?>">Modifier</a>
                                <a href="supprimer_activite.php?id=<?php echo $row['id_activite']; ?>" onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-activity">Aucune activité récente.</p>
        <?php endif; ?>
    </section>

</main>

</body>
</html>
