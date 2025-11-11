<?php
session_start();
if (!isset($_SESSION['id_enseignant'])) {
    header("Location: login.php");
    exit();
}

require 'conn.php';

$id_enseignant = $_SESSION['id_enseignant'];

// Vérifier si un id_enseignant est passé dans l'URL
if (isset($_GET['id_enseignant']) && !empty($_GET['id_enseignant'])) {
    $id_enseignant_vu = $_GET['id_enseignant'];

    // Vérification si l'enseignant accédant a accès à l'agenda de l'enseignant sélectionné
    $query = "
        SELECT 1 
        FROM partage_agenda 
        WHERE id_enseignant_accedant = ? AND id_agenda IN (
            SELECT id_agenda FROM agendas WHERE id_enseignant = ?
        )";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $id_enseignant, $id_enseignant_vu);
    $stmt->execute();
    $stmt->store_result();

    // Si l'enseignant accédant n'a pas de partage explicite, vérifier si c'est le chef de département
    if ($stmt->num_rows == 0) {
        $stmt->close();
        // Vérifier si l'enseignant est chef de département
        $query = "
            SELECT 1 
            FROM enseignants 
            WHERE id_enseignant = ? AND id_enseignant IN (
                SELECT id_enseignant FROM enseignants WHERE id_departement = (
                    SELECT id_departement FROM enseignants WHERE id_enseignant = ?
                ) AND role = 'chef'
            )";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $id_enseignant, $id_enseignant);
        $stmt->execute();
        $stmt->store_result();

        // Si c'est un chef de département, permettre l'accès
        if ($stmt->num_rows > 0) {
            // L'enseignant est chef de département, donc accès autorisé
            $stmt->close();
        } else {
            // Sinon, accès interdit
            echo "Vous n'avez pas l'autorisation d'accéder à cet agenda.";
            exit();
        }
    } else {
        $stmt->close();
    }

    // Récupérer les activités de l'enseignant
    $query = "
        SELECT a.nom_activite, a.type_activite, a.date, a.heure_debut, a.heure_fin
        FROM activites a
        JOIN agendas ag ON a.id_agenda = ag.id_agenda
        WHERE ag.id_enseignant = ?
        ORDER BY a.date, a.heure_debut
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $id_enseignant_vu);
    $stmt->execute();
    $result = $stmt->get_result();

    $activites = [];
    while ($row = $result->fetch_assoc()) {
        $activites[] = $row;
    }
    $stmt->close();
} else {
    echo "Aucun enseignant sélectionné.";
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de l'Enseignant</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f6f8; color: #34495e; }
        h1 { color: #3498db; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; }
        th { background-color: #ecf0f1; }
        tr:nth-child(even) { background-color: #f9fafb; }
        .message { color: #e74c3c; font-size: 1.2rem; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>

<h1>Agenda de l'Enseignant</h1>

<?php if (count($activites) > 0): ?>
    <table>
        <tr>
            <th>Nom</th>
            <th>Type</th>
            <th>Date</th>
            <th>Début</th>
            <th>Fin</th>
        </tr>
        <?php foreach ($activites as $act): ?>
        <tr>
            <td><?= htmlspecialchars($act['nom_activite']) ?></td>
            <td><?= htmlspecialchars($act['type_activite']) ?></td>
            <td><?= htmlspecialchars($act['date']) ?></td>
            <td><?= htmlspecialchars($act['heure_debut']) ?></td>
            <td><?= htmlspecialchars($act['heure_fin']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <div class="message">Aucune activité n'a été trouvée pour cet enseignant.</div>
<?php endif; ?>

</body>
</html>
