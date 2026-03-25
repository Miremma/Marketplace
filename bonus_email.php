<?php
session_start();
include('bd.php');

if (isset($_GET['id_destinateur'])) {
    $id_destinateur = intval($_GET['id_destinateur']);

    $stmt = $conn->prepare("SELECT email FROM utilisateurs WHERE idu = ?");
    $stmt->bind_param("i", $id_destinateur);
    $stmt->execute();
    $result      = $stmt->get_result();
    $utilisateur = $result->fetch_assoc();

    if ($utilisateur && !empty($utilisateur['email'])) {
        $sujet    = "Vous avez reçu un nouveau message";
        $message  = "Bonjour,\n\nVous avez reçu un nouveau message concernant votre annonce.\nConnectez-vous à votre compte pour le lire et y répondre.\n\nCordialement,\nL'équipe MACK";
        $headers  = "From: mack@tondomaine.fr";
        @mail($utilisateur['email'], $sujet, $message, $headers);
    }
}
?>
