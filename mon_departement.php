<?php
session_start();
if (!isset($_SESSION['id_enseignant'])) {
    header("Location: login.php");
    exit();
}
require 'conn.php';

$id_enseignant = $_SESSION['id_enseignant'];

// Récupérer le département et vérifier si l'enseignant est chef
$query = "
    SELECT e.id_departement, d.id_chef 
    FROM enseignants e 
    JOIN departements d ON e.id_departement = d.id_departement 
    WHERE e.id_enseignant = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $id_enseignant);
$stmt->execute();
$stmt->bind_result($id_departement, $id_chef);
$stmt->fetch();
$stmt->close();

$chef_access = ($id_enseignant == $id_chef);

// Récupérer les activités du département
$activites = [];
$query = "
    SELECT a.nom_activite, a.type_activite, a.date, a.heure_debut, a.heure_fin
    FROM activites a
    JOIN agenda_departement ad ON a.id_agenda = ad.id_agenda_dep
    WHERE ad.id_departement = ?
    ORDER BY a.date, a.heure_debut
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_departement);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $activites[] = $row;
}
$stmt->close();

// Liste des enseignants du même département
$stmt = $conn->prepare("SELECT id_enseignant, nom, prenom FROM enseignants WHERE id_departement = ?");
$stmt->bind_param("i", $id_departement);
$stmt->execute();
$enseignants = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Département</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f6fa;
            color: #34495e;
            margin: 0;
            padding: 0;
        }

        h1 {
            color: #2980b9;
            text-align: center;
            margin-top: 40px;
            font-size: 32px;
        }

        h2 {
            color: #2980b9;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .agenda, .enseignants {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border: 1px solid #ecf0f1;
        }

        th {
            background-color: #ecf0f1;
            color: #2c3e50;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        select, button {
            padding: 12px;
            margin-top: 20px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            width: 100%;
            max-width: 300px;
            display: inline-block;
        }

        button {
            background-color: #2980b9;
            color: white;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #3498db;
        }

        .form-section {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
        }

        .form-section label {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .form-section input[type="checkbox"] {
            margin-right: 10px;
        }

        .message {
            color: red;
            font-weight: bold;
            margin-top: 20px;
        }

        .success-message {
            color: green;
        }

        .message-container {
            margin-top: 20px;
            text-align: center;
        }

        .agenda .message, .enseignants .message {
            text-align: left;
            color: #e74c3c;
        }
        
        .agenda table, .enseignants table {
            margin-top: 20px;
            border-spacing: 0;
            width: 100%;
        }

        .enseignant-select {
            display: flex;
            flex-direction: column;
        }

        /* Responsiveness */
        @media (max-width: 768px) {
            h1 {
                font-size: 28px;
            }

            .agenda, .enseignants {
                padding: 15px;
            }

            table {
                font-size: 14px;
            }

            select, button {
                font-size: 14px;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Agenda du Département</h1>

    <!-- Agenda de département -->
    <div class="agenda">
        <h2>Activités de mon département</h2>
        <table>
            <tr>
                <th>Nom</th>
                <th>Type</th>
                <th>Date</th>
                <th>Début</th>
                <th>Fin</th>
            </tr>
            <?php if (count($activites) > 0): ?>
                <?php foreach ($activites as $act): ?>
                    <tr>
                        <td><?= htmlspecialchars($act['nom_activite']) ?></td>
                        <td><?= htmlspecialchars($act['type_activite']) ?></td>
                        <td><?= htmlspecialchars($act['date']) ?></td>
                        <td><?= htmlspecialchars($act['heure_debut']) ?></td>
                        <td><?= htmlspecialchars($act['heure_fin']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align: center;">Aucune activité à afficher pour ce département.</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <!-- Voir l'agenda d'un autre enseignant -->
    <div class="enseignants">
        <h2>Voir l'agenda d'un autre enseignant</h2>
        <form method="get" action="mon_departement.php">
            <select name="id_enseignant">
                <option value="">-- Sélectionnez --</option>
                <?php
                $stmt = $conn->prepare("SELECT id_enseignant, nom, prenom FROM enseignants WHERE id_departement = ?");
                $stmt->bind_param("i", $id_departement);
                $stmt->execute();
                $enseignants_list = $stmt->get_result();
                while ($ens = $enseignants_list->fetch_assoc()):
                    if ($ens['id_enseignant'] != $id_enseignant): ?>
                        <option value="<?= $ens['id_enseignant'] ?>">
                            <?= htmlspecialchars($ens['nom']) . " " . htmlspecialchars($ens['prenom']) ?>
                        </option>
                <?php endif; endwhile; ?>
            </select>
            <input type="hidden" name="voir_agenda" value="1">
            <button type="submit">Voir l'agenda</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_enseignant'], $_GET['voir_agenda']) && $_GET['id_enseignant'] !== "") {
            $id_autre = $_GET['id_enseignant'];

            if ($chef_access) {
                $has_access = true;
            } else {
                $query = "SELECT 1 FROM partage_agenda WHERE id_enseignant_accedant = ? AND id_agenda IN (
                    SELECT id_agenda FROM agenda_enseignant WHERE id_enseignant = ?)";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ss", $id_enseignant, $id_autre);
                $stmt->execute();
                $stmt->store_result();
                $has_access = $stmt->num_rows > 0;
                $stmt->close();
            }

            if ($has_access) {
                $query = "
                    SELECT a.nom_activite, a.type_activite, a.date, a.heure_debut, a.heure_fin
                    FROM activites a
                    JOIN agendas ag ON a.id_agenda = ag.id_agenda
                    WHERE ag.id_enseignant = ?
                    ORDER BY a.date, a.heure_debut
                ";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("s", $id_autre);
                $stmt->execute();
                $result = $stmt->get_result();

                echo "<div class='agenda'><h2>Agenda de l'enseignant sélectionné</h2><table><tr><th>Nom</th><th>Type</th><th>Date</th><th>Début</th><th>Fin</th></tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>" . htmlspecialchars($row['nom_activite']) . "</td><td>" . htmlspecialchars($row['type_activite']) . "</td><td>" . htmlspecialchars($row['date']) . "</td><td>" . htmlspecialchars($row['heure_debut']) . "</td><td>" . htmlspecialchars($row['heure_fin']) . "</td></tr>";
                }
                echo "</table></div>";
                $stmt->close();
            } else {
                echo "<p class='message'>Vous n'avez pas accès à l'agenda de cet enseignant.</p>";
            }
        }
        ?>
    </div>

    <!-- Partager l'agenda -->
    <div class="enseignants">
        <h2>Partager mon agenda avec des collègues</h2>
        
        <form method="post" action="mon_departement.php">
            <div class="form-section">
                <?php
                $stmt = $conn->prepare("SELECT id_enseignant, nom, prenom FROM enseignants WHERE id_departement = ?");
                $stmt->bind_param("i", $id_departement);
                $stmt->execute();
                $enseignants_share = $stmt->get_result();
                while ($ens = $enseignants_share->fetch_assoc()):
                    if ($ens['id_enseignant'] != $id_enseignant): ?>
                        <label>
                            <input type="checkbox" name="partager_avec[]" value="<?= $ens['id_enseignant'] ?>">
                            <?= htmlspecialchars($ens['nom']) . " " . htmlspecialchars($ens['prenom']) ?>
                        </label>
                <?php endif; endwhile; ?>
            </div>
            <button type="submit" name="share_agenda">Partager</button>
            <?php 
                if ($chef_access) {
                    echo '<a href="ajouter_enseignant.php">
                            <button type="button">Ajouter un nouvel enseignant</button>
                        </a>
                        <button type="submit" name="supprimer">supprimer</button>';
                }
?>

            
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['share_agenda'])) {
            if (isset($_POST['partager_avec']) && is_array($_POST['partager_avec'])) {
                $stmt = $conn->prepare("SELECT id_agenda FROM agendas WHERE id_enseignant = ?");
                $stmt->bind_param("s", $id_enseignant);
                $stmt->execute();
                $stmt->bind_result($id_agenda_perso);
                $stmt->fetch();
                $stmt->close();

                if ($id_agenda_perso) {
                    $stmt = $conn->prepare("DELETE FROM partage_agenda WHERE id_agenda = ?");
                    $stmt->bind_param("s", $id_agenda_perso);
                    $stmt->execute();
                    $stmt->close();

                    $stmt = $conn->prepare("INSERT INTO partage_agenda (id_agenda, id_enseignant_accedant) VALUES (?, ?)");
                    foreach ($_POST['partager_avec'] as $id_dest) {
                        $stmt->bind_param("ss", $id_agenda_perso, $id_dest);
                        $stmt->execute();
                    }
                    $stmt->close();

                    echo "<p class='message success-message'>Agenda partagé avec succès.</p>";
                } else {
                    echo "<p class='message'>Erreur : Agenda non trouvé.</p>";
                }
            } else {
                echo "<p class='message'>Veuillez sélectionner au moins un enseignant.</p>";
            }
        }
        
         
        
   

    
    
    
    
        ?>
    </div>
</div>

</body>
</html>
