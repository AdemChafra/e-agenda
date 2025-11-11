<?php
session_start();
include 'conn.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id_enseignant'])) {
    header('Location: login.php');
    exit();
}

// Récupérer les départements
$sql_departements = "SELECT departements.id_departement, departements.nom, departements.adresse, departements.id_chef, enseignants.nom AS chef_nom
                     FROM departements
                     LEFT JOIN enseignants ON departements.id_chef = enseignants.id_enseignant";
$res_departements = mysqli_query($conn, $sql_departements);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Départements et Agenda</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- FontAwesome Icons -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .header {
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 40px;
            border-bottom: 4px solid #0056b3;
        }

        .header h1 {
            font-size: 36px;
            margin: 0;
            font-weight: 600;
        }

        .header p {
            font-size: 18px;
            margin-top: 10px;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 40px auto;
            background-color: white;
            padding: 30px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h2 {
            color: #333;
            font-size: 32px;
            margin-bottom: 30px;
            text-align: center;
        }

        .departement-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            padding: 0;
        }

        .departement-card {
            background-color: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .departement-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }

        .departement-card h3 {
            font-size: 24px;
            margin: 0;
            color: #007bff;
        }

        .departement-card p {
            font-size: 16px;
            margin: 10px 0;
        }

        .departement-card ul {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }

        .departement-card li {
            background-color: #f1f1f1;
            padding: 12px;
            margin-bottom: 12px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .departement-card li strong {
            font-weight: 600;
        }

        .departement-card a {
            text-decoration: none;
            color: #007bff;
            font-weight: 500;
        }

        .departement-card a:hover {
            text-decoration: underline;
        }

        .activity-type {
            font-size: 14px;
            font-weight: 500;
            color: #555;
        }

        .activity-time {
            color: #007bff;
            font-weight: 600;
        }

        /* Add responsive design for mobile */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 28px;
            }

            .header p {
                font-size: 16px;
            }

            h2 {
                font-size: 28px;
            }

            .departement-card {
                padding: 15px;
            }

            .departement-card h3 {
                font-size: 20px;
            }

            .departement-card p {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    <!-- En-tête -->
    <div class="header">
        <h1><i class="fas fa-building"></i> Bienvenue sur l'agenda des départements</h1>
        <p>Consultez les départements et leurs agendas associés</p>
    </div>

<div class="container">

    <!-- Retour au menu button -->
    <div style="margin-bottom: 20px;">
        <a href="menu.php">
            <button style="padding: 10px 20px; background-color: #2980b9; color: white; border: none; border-radius: 6px; cursor: pointer;">
                ← Retour au menu
            </button>
        </a>
    </div>

    <h2>Départements</h2>
    
    <?php if (mysqli_num_rows($res_departements) > 0): ?>
        <div class="departement-list">
            <?php while ($row = mysqli_fetch_assoc($res_departements)): ?>
                <div class="departement-card">
                    <h3><?= htmlspecialchars($row['nom']) ?> <i class="fas fa-cogs"></i></h3>
                    <p><i class="fas fa-map-marker-alt"></i> Adresse : <?= htmlspecialchars($row['adresse']) ?></p>
                    <p><i class="fas fa-user-tie"></i> Chef du département : <?= htmlspecialchars($row['chef_nom']) ?></p>

                    <!-- Récupérer l'agenda du département -->
                    <?php
                    $id_departement = $row['id_departement'];

                    $agenda_query = "SELECT id_agenda_dep FROM agenda_departement WHERE id_departement = '$id_departement' LIMIT 1";
                    $agenda_result = mysqli_query($conn, $agenda_query);

                    if ($agenda_row = mysqli_fetch_assoc($agenda_result)) {
                        $id_agenda_dep = $agenda_row['id_agenda_dep'];

                        $activites_sql = "SELECT * FROM activites WHERE id_agenda = '$id_agenda_dep' ORDER BY date DESC";
                        $activites_res = mysqli_query($conn, $activites_sql);
                    ?>
                        <h4><i class="fas fa-calendar-alt"></i> Agenda du Département</h4>
                        <?php if (mysqli_num_rows($activites_res) > 0): ?>
                            <ul>
                                <?php while ($activite = mysqli_fetch_assoc($activites_res)): ?>
                                    <li>
                                        <strong><?= htmlspecialchars($activite['nom_activite']) ?></strong><br>
                                        <span class="activity-type"><i class="fas fa-tags"></i> <?= htmlspecialchars($activite['type_activite']) ?></span><br>
                                        <span class="activity-time"><i class="fas fa-clock"></i> <?= htmlspecialchars($activite['date']) ?> de <?= htmlspecialchars($activite['heure_debut']) ?> à <?= htmlspecialchars($activite['heure_fin']) ?></span><br>
                                        <span><i class="fas fa-eye"></i> Visibilité : <?= htmlspecialchars($activite['visibilite']) ?></span><br>
                                        <span><i class="fas fa-user"></i> Créé par : <?= htmlspecialchars($activite['createur']) ?></span>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        <?php else: ?>
                            <p><i class="fas fa-exclamation-triangle"></i> Aucune activité disponible pour ce département.</p>
                        <?php endif; ?>
                    <?php
                    } else {
                        echo "<p><i class=\"fas fa-exclamation-triangle\"></i> Aucun agenda disponible pour ce département.</p>";
                    }
                    ?>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>Aucun département trouvé.</p>
    <?php endif; ?>
</div>
