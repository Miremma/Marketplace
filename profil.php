<?php
session_start();
include('bd.php');

if (!isset($_SESSION['idu'])) {
    header("Location: connexion.php");
    exit();
}

$id_user = intval($_SESSION['idu']);

$stmt = $conn->prepare("SELECT * FROM utilisateurs WHERE idu = ?");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();

if (!$user) {
    die("Utilisateur introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Mon Profil</h2>

<p><strong>Nom :</strong> <?= htmlspecialchars($user['nom']) ?></p>
<p><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></p>
<p><strong>Date d'inscription :</strong> <?= htmlspecialchars($user['date_inscription']) ?></p>

<br>
<a href="mes_annonces.php">📦 Mes annonces</a><br><br>
<a href="liste_messages.php">💬 Mes messages</a><br><br>
<a href="deconnexion.php" style="color:red;">Se déconnecter</a>

</body>
</html>
