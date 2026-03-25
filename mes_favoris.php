<?php
session_start();
include('bd.php');

if (!isset($_SESSION['idu'])) {
    header('Location: connexion.php');
    exit();
}

$idu = intval($_SESSION['idu']);

// Récupérer les favoris avec les infos des annonces
// Note: on utilise a.ida (et non a.id) pour être cohérent avec la BDD
$stmt = $conn->prepare("
    SELECT a.*, f.date_ajout AS date_favori
    FROM favoris f
    INNER JOIN annonces a ON f.ida = a.ida
    WHERE f.idu = ?
    ORDER BY f.date_ajout DESC
");
$stmt->bind_param("i", $idu);
$stmt->execute();
$result  = $stmt->get_result();
$favoris = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Favoris</title>
</head>
<body>

<div class="favoris-container">

    <div class="favoris-header">
        <h1>❤️ Mes Favoris</h1>
        <span class="badge"><?= count($favoris) ?> annonce<?= count($favoris) > 1 ? 's' : '' ?></span>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <?php if (empty($favoris)): ?>
        <div class="empty-state">
            <div class="empty-icon">💔</div>
            <p>Vous n'avez pas encore de favoris.</p>
            <a href="annonces.php" class="btn-primary">Parcourir les annonces</a>
        </div>
    <?php else: ?>
        <div class="favoris-grid">
            <?php foreach ($favoris as $annonce): ?>
                <div class="card">

                    <?php if (!empty($annonce['image'])): ?>
                        <div class="card-img">
                            <img src="uploads/<?= htmlspecialchars($annonce['image']) ?>"
                                 alt="<?= htmlspecialchars($annonce['titre']) ?>">
                        </div>
                    <?php else: ?>
                        <div class="card-img no-img">📦</div>
                    <?php endif; ?>

                    <div class="card-body">
                        <h2 class="card-title"><?= htmlspecialchars($annonce['titre']) ?></h2>

                        <p class="card-desc">
                            <?= nl2br(htmlspecialchars(substr($annonce['description'], 0, 100))) ?>...
                        </p>

                        <div class="card-meta">
                            <span class="prix"><?= number_format($annonce['prix'], 2, ',', ' ') ?> €</span>
                            <?php if (!empty($annonce['categorie'])): ?>
                                <span class="categorie"><?= htmlspecialchars($annonce['categorie']) ?></span>
                            <?php endif; ?>
                        </div>

                        <p class="date-favori">
                            ❤️ Ajouté le <?= date('d/m/Y à H:i', strtotime($annonce['date_favori'])) ?>
                        </p>

                        <div class="card-actions">
                            <a href="details_annonces.php?ida=<?= $annonce['ida'] ?>" class="btn-voir">
                                Voir l'annonce
                            </a>

                            <form action="toggle_favori.php" method="POST">
                                <input type="hidden" name="ida" value="<?= $annonce['ida'] ?>">
                                <input type="hidden" name="redirect" value="mes_favoris.php">
                                <button type="submit" class="btn-retirer"
                                        onclick="return confirm('Retirer de vos favoris ?')">
                                    🗑️ Retirer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
