<?php
session_start();
include('bd.php');

if (!isset($_SESSION['idu'])) {
    header("Location: connexion.php");
    exit();
}

$idu_connecte = intval($_SESSION['idu']);

$stmt = $conn->prepare("
    SELECT a.*,
        (SELECT COUNT(*) FROM favoris f WHERE f.idu = ? AND f.ida = a.ida) AS est_favori
    FROM annonces a
    WHERE a.idu = ?
    ORDER BY a.date_publication DESC
");
$stmt->bind_param("ii", $idu_connecte, $idu_connecte);
$stmt->execute();
$result   = $stmt->get_result();
$annonces = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes annonces</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        img { width: 80px; height: auto; }
        .btn-modif { color: blue; font-weight: bold; text-decoration: none; }
        .btn-suppr { color: red; font-weight: bold; text-decoration: none; }
        .btn-favori { padding: 4px 8px; background-color: red; color: white; border-radius: 4px; text-decoration: none; }
    </style>
</head>
<body>

<h1>Mes annonces</h1>
<a href="ajout_annonces.php">➕ Publier une nouvelle annonce</a>
<br><br>

<?php if (isset($_GET['deleted'])): ?>
    <p style="color:green;">Annonce supprimée avec succès.</p>
<?php endif; ?>
<?php if (isset($_GET['success'])): ?>
    <p style="color:green;">Annonce modifiée avec succès.</p>
<?php endif; ?>

<?php if (empty($annonces)): ?>
    <p>Vous n'avez pas encore d'annonces.</p>
<?php else: ?>
<table>
    <thead>
    <tr>
        <th>Image</th>
        <th>Titre</th>
        <th>Prix</th>
        <th>Date</th>
        <th>Actions</th>
        <th>Favoris</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($annonces as $a): ?>
    <tr>
        <td><img src="uploads/<?= htmlspecialchars($a['image']) ?>" alt="Image"></td>
        <td><?= htmlspecialchars($a['titre']) ?></td>
        <td><?= htmlspecialchars($a['prix']) ?> €</td>
        <td><?= htmlspecialchars($a['date_publication']) ?></td>
        <td>
            <a href="modifier_annonces.php?ida=<?= $a['ida'] ?>" class="btn-modif">Modifier</a> |
            <a href="supprimer_annonces.php?ida=<?= $a['ida'] ?>"
               class="btn-suppr"
               onclick="return confirm('Es-tu sûr de vouloir supprimer cette annonce ?');">
               Supprimer
            </a>
        </td>
        <td>
            <a href="toggle_favori.php?ida=<?= $a['ida'] ?>" class="btn-favori">
                <?= $a['est_favori'] ? '💔 Retirer' : '❤️ Ajouter' ?>
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif;?>

<a href="index.php">⬅ Retour à l'accueil</a>

</body>
</html>
