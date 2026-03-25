
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);


session_start();
include('bd.php');

$sql    = "SELECT * FROM annonces WHERE 1=1";
$params = [];
$types  = "";

if (!empty($_GET['recherche'])) {
    $sql .= " AND titre LIKE ?";
    $params[] = "%" . $_GET['recherche'] . "%";
    $types   .= "s";
}

if (!empty($_GET['categorie'])) {
    $sql .= " AND categorie = ?";
    $params[] = $_GET['categorie'];
    $types   .= "s";
}

if (!empty($_GET['prix_min'])) {
    $sql .= " AND prix >= ?";
    $params[] = (int)$_GET['prix_min'];
    $types   .= "i";
}

if (!empty($_GET['prix_max'])) {
    $sql .= " AND prix <= ?";
    $params[] = (int)$_GET['prix_max'];
    $types   .= "i";
}

$sql .= " ORDER BY date_publication DESC";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result   = $stmt->get_result();
$annonces = [];
while ($row = $result->fetch_assoc()) {
    $annonces[] = $row;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MarketPlace</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">MarketPlace</a>

    <form class="search-bar" method="GET">
        <input type="text" name="recherche" placeholder="Rechercher un objet..."
               value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>">
        <button type="submit">🔍</button>
    </form>

    <div class="header-icons">
        <a href="liste_messages.php">💬</a>
        <a href="mes_annonces.php">📦</a>
        <a href="profil.php">👤</a>
        <a href="ajout_annonces.php" class="add-btn">➕</a>
    </div>
</header>

<section class="categories">
    <a href="?categorie=Informatique">💻 Informatique</a>
    <a href="?categorie=Vêtements">👕 Vêtements</a>
    <a href="?categorie=Maison">🏠 Maison</a>
    <a href="?categorie=Téléphones">📱 Téléphones</a>
    <a href="?categorie=Auto">🚗 Auto</a>
    <a href="?categorie=Gaming">🎮 Gaming</a>
</section>

<div class="main-container">

    <aside class="sidebar">
        <form method="GET">
            <label>Prix min</label>
            <input type="number" name="prix_min" value="<?= htmlspecialchars($_GET['prix_min'] ?? '') ?>">

            <label>Prix max</label>
            <input type="number" name="prix_max" value="<?= htmlspecialchars($_GET['prix_max'] ?? '') ?>">

            <label>Catégorie</label>
            <select name="categorie">
                <option value="">Toutes</option>
                <?php foreach (['Informatique','Vêtements','Maison','Téléphones','Auto','Gaming'] as $cat): ?>
                    <option value="<?= $cat ?>" <?= (($_GET['categorie'] ?? '') == $cat) ? 'selected' : '' ?>>
                        <?= $cat ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Filtrer</button>
        </form>
    </aside>

    <section class="annonces">
        <?php if (empty($annonces)): ?>
            <p>Aucune annonce trouvée.</p>
        <?php else: ?>
            <?php foreach ($annonces as $a): ?>
                <div class="card">
                    <a href="details_annonces.php?ida=<?= $a['ida'] ?>">
                        <img src="uploads/<?= htmlspecialchars($a['image']) ?>" alt="Annonce">
                    </a>
                    <div class="card-content">
                        <h4><?= htmlspecialchars($a['titre']) ?></h4>
                        <p class="price"><?= htmlspecialchars($a['prix']) ?> €</p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

</div>

</body>
</html>
