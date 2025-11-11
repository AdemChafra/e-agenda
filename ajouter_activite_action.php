<?php
session_start();
include 'conn.php';

// Vérifier que l'enseignant est connecté
if (!isset($_SESSION['id_enseignant'])) {
    header('Location: login.php');
    exit();
}

$id_enseignant = $_SESSION['id_enseignant'];

// Récupérer l'id_agenda associé à l'enseignant
$result = mysqli_query($conn, "SELECT id_agenda FROM agendas WHERE id_enseignant = $id_enseignant");
if (!$result || mysqli_num_rows($result) == 0) {
    die('Aucun agenda trouvé pour cet enseignant.');
}
$row = mysqli_fetch_assoc($result);
$id_agenda = $row['id_agenda'];

// Récupérer les données du formulaire
$nom_activite = mysqli_real_escape_string($conn, $_POST['nom_activite']);
$type_activite = mysqli_real_escape_string($conn, $_POST['type_activite']);
$date = $_POST['date'];
$heure_debut = $_POST['heure_debut'];
$heure_fin = $_POST['heure_fin'];
$visibilite = $_POST['visibilite'];

// Vérifier si la visibilité est correcte (valide)
$visibilite_options = ['prive', 'partage', 'public'];
if (!in_array($visibilite, $visibilite_options)) {
    die('Valeur de visibilité non valide.');
}

// Ajouter l'activité en liant à id_agenda
$sql = "
INSERT INTO activites (id_agenda, nom_activite, type_activite, date, heure_debut, heure_fin, visibilite)
VALUES ('$id_agenda', '$nom_activite', '$type_activite', '$date', '$heure_debut', '$heure_fin', '$visibilite')
";

if (mysqli_query($conn, $sql)) {
    header('Location: mon_agenda.php');
    exit();
} else {
    echo "Erreur : " . mysqli_error($conn);
}
?>
