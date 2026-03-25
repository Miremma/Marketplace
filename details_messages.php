<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include('bd.php');

if (!isset($_SESSION['idu'])) {
    header("Location: connexion.php");
    exit();
}

$id_expediteur = intval($_SESSION['idu']);

if (!isset($_GET['ida']) || empty($_GET['ida'])) {
    die("Aucune annonce sélectionnée.");
}

$id_annonce = intval($_GET['ida']);

// Récupérer l'annonce
$stmt = $conn->prepare("SELECT idu, titre FROM annonces WHERE ida = ?");
$stmt->bind_param("i", $id_annonce);
$stmt->execute();
$annonce = $stmt->get_result()->fetch_assoc();

if (!$annonce) {
    die("Annonce introuvable.");
}

$id_destinateur = intval($annonce['idu']);
$titre_annonce  = $annonce['titre'];

// Envoi d'un message
if (!empty($_POST['contenu'])) {
    $contenu = trim($_POST['contenu']);

    $stmt2 = $conn->prepare("INSERT INTO messages (id_expediteur, id_destinateur, ida, contenu, date_envoi) VALUES (?, ?, ?, ?, NOW())");
    $stmt2->bind_param("iiis", $id_expediteur, $id_destinateur, $id_annonce, $contenu);
    $stmt2->execute();

    // Notification email
    $stmt3 = $conn->prepare("SELECT mail FROM utilisateurs WHERE idu = ?");
    $stmt3->bind_param("i", $id_destinateur);
    $stmt3->execute();
    $utilisateur = $stmt3->get_result()->fetch_assoc();

    if ($utilisateur && !empty($utilisateur['email'])) {
        $sujet   = "Vous avez reçu un nouveau message";
        $message = "Bonjour,\n\nVous avez reçu un message concernant votre annonce : $titre_annonce.\nConnectez-vous pour le lire.\n\nCordialement,\nL'équipe MACK";
        @mail($utilisateur['email'], $sujet, $message, "From: mack@tondomaine.fr");
    }

    header("Location: details_messages.php?ida=$id_annonce");
    exit();
}

// Récupération des messages
$stmt4 = $conn->prepare("
    SELECT * FROM messages
    WHERE ida = ?
    AND (
        (id_expediteur = ? AND id_destinateur = ?)
        OR
        (id_expediteur = ? AND id_destinateur = ?)
    )
    ORDER BY date_envoi ASC
");
$stmt4->bind_param("iiiii", $id_annonce, $id_expediteur, $id_destinateur, $id_destinateur, $id_expediteur);
$stmt4->execute();
$result = $stmt4->get_result();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Messages - <?= htmlspecialchars($titre_annonce) ?></title>
    <link rel="stylesheet" href="style_messages.css">
</head>
<body>

<h2>Conversation : <?= htmlspecialchars($titre_annonce) ?></h2>

<div id="messages">
    <?php if ($result->num_rows == 0): ?>
        <p>Aucun message pour le moment.</p>
    <?php else: ?>
        <?php while ($msg = $result->fetch_assoc()): ?>
            <?php if ($msg['id_expediteur'] == $id_expediteur): ?>
                <div class="msg-moi">
                    <strong>Moi :</strong> <?= htmlspecialchars($msg['contenu']) ?>
                    <br><em><?= htmlspecialchars($msg['date_envoi']) ?></em><br>
                    <a href="supprimer_messages.php?idm=<?= $msg['idm'] ?>"
                       onclick="return confirm('Supprimer ce message ?')">Supprimer</a>
                </div>
            <?php else: ?>
                <div class="msg-lui">
                    <strong>Lui :</strong> <?= htmlspecialchars($msg['contenu']) ?>
                    <br><em><?= htmlspecialchars($msg['date_envoi']) ?></em><br>
                    <a href="supprimer_messages.php?idm=<?= $msg['idm'] ?>"
                       onclick="return confirm('Supprimer ce message ?')">Supprimer</a>
                </div>
            <?php endif; ?>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<form method="POST">
    <textarea name="contenu" placeholder="Écrire un message..." required></textarea><br>
    <button type="submit">Envoyer</button>
</form>

<br>
<a href="supprimer_messages.php?ida=<?= $id_annonce ?>"
   onclick="return confirm('Supprimer toute la conversation ?')"
   style="color:red;">Supprimer la conversation</a>

<br><br>
<a href="liste_messages.php">⬅ Retour aux conversations</a>

</body>
</html>
