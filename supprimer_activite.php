<?php
include 'conn.php';

if (isset($_GET['id'])) {
    $id_activite = intval($_GET['id']);

    // 1. Supprimer les événements liés
    $sql_delete_evenements = "DELETE FROM evenements WHERE id_activite = '$id_activite'";
    mysqli_query($conn, $sql_delete_evenements);

    // 2. Ensuite seulement supprimer l'activité
    $sql_delete_activite = "DELETE FROM activites WHERE id_activite = '$id_activite'";
    if (mysqli_query($conn, $sql_delete_activite)) {
        header('Location: mon_agenda.php');
        exit();
    } else {
        echo "Erreur lors de la suppression : " . mysqli_error($conn);
    }
}
?>
