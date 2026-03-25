<?php
session_start();
include('bd.php');

if (!isset($_SESSION['idu'])) {
    header("Location: connexion.php");
    exit();
}

if (isset($_GET['ida'])) {
    $id = intval($_GET['ida']);

    // Supprimer l'image du serveur avant de supprimer la ligne
    $stmt = $conn->prepare("SELECT image FROM annonces WHERE ida = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $infos  = $result->fetch_assoc();

    if ($infos && !empty($infos['image']) && file_exists("uploads/" . $infos['image'])) {
        unlink("uploads/" . $infos['image']);
    }

    $stmt2 = $conn->prepare("DELETE FROM annonces WHERE ida = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();

    header("Location: mes_annonces.php?deleted=1");
    exit();
}
?>
