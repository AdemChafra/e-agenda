<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['id_enseignant'])) {
    header('Location: login.php');
    exit();
}

$id_enseignant = $_SESSION['id_enseignant'];

if (isset($_GET['id']) && !isset($_GET['confirm'])) {
    $id_note = intval($_GET['id']);
    $sql = "SELECT n.titre FROM notes n
            JOIN blocnotes b ON n.id_bloc_note = b.id_bloc_note
            WHERE n.id_note = $id_note AND b.id_enseignant = '$id_enseignant'";
    $res = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($res)) {
        echo "<!DOCTYPE html>
        <html lang='fr'>
        <head>
            <meta charset='UTF-8'>
            <title>Confirmer la suppression</title>
            <style>
                body {
                    font-family: 'Segoe UI', sans-serif;
                    background: linear-gradient(135deg, #f0f0f0, #e0e0e0);
                    height: 100vh;
                    margin: 0;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .container {
                    background: white;
                    padding: 40px;
                    border-radius: 16px;
                    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
                    text-align: center;
                    max-width: 400px;
                    width: 90%;
                }
                h2 {
                    margin-bottom: 20px;
                    color: #444;
                }
                .btn {
                    display: inline-block;
                    margin: 10px;
                    padding: 12px 24px;
                    border-radius: 8px;
                    font-weight: bold;
                    text-decoration: none;
                    transition: 0.3s;
                }
                .btn.yes {
                    background-color: #e74c3c;
                    color: white;
                }
                .btn.no {
                    background-color: #2ecc71;
                    color: white;
                }
                .btn:hover {
                    transform: scale(1.05);
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <h2>Supprimer la note :<br><em>\"" . htmlspecialchars($row['titre']) . "\"</em> ?</h2>
                <a class='btn yes' href='supprimer_note.php?id=$id_note&confirm=1'>✅ Oui, supprimer</a>
                <a class='btn no' href='blocnotes.php'>❌ Annuler</a>
            </div>
        </body>
        </html>";
        exit();
    }
}

if (isset($_GET['id']) && isset($_GET['confirm'])) {
    $id_note = intval($_GET['id']);
    $check = "SELECT n.id_note FROM notes n
              JOIN blocnotes b ON n.id_bloc_note = b.id_bloc_note
              WHERE n.id_note = $id_note AND b.id_enseignant = '$id_enseignant'";
    $res = mysqli_query($conn, $check);

    if (mysqli_num_rows($res) > 0) {
        mysqli_query($conn, "DELETE FROM notes WHERE id_note = $id_note");
    }
}

header('Location: blocnotes.php');
exit();
