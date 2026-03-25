<?php
session_start();
include('bd.php');

if (!isset($_SESSION['idu'])) {
    header("Location: connexion.php");
    exit();
}

$id_user = intval($_SESSION['idu']);

// Supprimer un message unique
if (isset($_GET['idm'])) {
    $idm = intval($_GET['idm']);

    $stmt = $conn->prepare("
        DELETE FROM messages
        WHERE idm = ?
        AND (id_expediteur = ? OR id_destinateur = ?)
    ");
    $stmt->bind_param("iii", $idm, $id_user, $id_user);
    $stmt->execute();

    // Retour à la page précédente
    $retour = $_SERVER['HTTP_REFERER'] ?? 'liste_messages.php';
    header("Location: " . $retour);
    exit();
}

// Supprimer toute une conversation
if (isset($_GET['ida'])) {
    $ida = intval($_GET['ida']);

    $stmt = $conn->prepare("
        DELETE FROM messages
        WHERE ida = ?
        AND (id_expediteur = ? OR id_destinateur = ?)
    ");
    $stmt->bind_param("iii", $ida, $id_user, $id_user);
    $stmt->execute();

    header("Location: liste_messages.php");
    exit();
}
?>
