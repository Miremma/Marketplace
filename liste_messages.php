<?php
session_start();
include('bd.php');

if (!isset($_SESSION['idu'])) {
    header("Location: connexion.php");
    exit();
}

$id_user = intval($_SESSION['idu']);

$stmt = $conn->prepare("
    SELECT a.ida, a.titre, MAX(m.date_envoi) AS derniere_date
    FROM messages m
    JOIN annonces a ON m.ida = a.ida
    WHERE m.id_expediteur = ? OR m.id_destinateur = ?
    GROUP BY a.ida, a.titre
    ORDER BY derniere_date DESC
");
$stmt->bind_param("ii", $id_user, $id_user);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes conversations</title>
</head>
<body>

<h2>Mes conversations</h2>

<?php if ($result->num_rows == 0): ?>
    <p>Aucune conversation.</p>
<?php else: ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <p>
            <a href="details_messages.php?ida=<?= $row['ida'] ?>">
                <?= htmlspecialchars($row['titre']) ?>
            </a>
        </p>
    <?php endwhile; ?>
<?php endif; ?>

<a href="index.php">⬅ Retour à l'accueil.</a>

</body>
</html>
