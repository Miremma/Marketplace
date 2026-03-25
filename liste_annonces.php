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
    ORDER BY a.date_publication DESC
");
$stmt->bind_param("i", $idu_connecte);
$stmt->execute();
$result   = $stmt->get_result();
$annonces = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Toutes les annonces</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        img { width: 50px; height: auto; }
        .btn-favori { padding: 4px 8px; background-color: red; color: white;
                      border-radius: 4px; text-decoration: none; }
    </style>
</head>
<body>

<h1>Toutes les annonces</h1>

<table>
    <thead>
    <tr>
        <th>Image</th>
        <th>Titre</th>
        <th>Prix</th>
        <th>Favoris</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($annonces as $a): ?>
        <tr>
            <td><img src="uploads/<?= htmlspecialchars($a['image']) ?>" alt="Annonce"></td>
            <td><?= htmlspecialchars($a['titre']) ?></td>
            <td><?= htmlspecialchars($a['prix']) ?> €</td>
            <td>
                <a href="toggle_favori.php?ida=<?= $a['ida'] ?>" class="btn-favori">
                    <?= $a['est_favori'] ? '💔 Retirer' : '❤️ Ajouter' ?>
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
