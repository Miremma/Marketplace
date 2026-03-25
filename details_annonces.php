<?php
session_start();
include('bd.php');

if (!isset($_GET['ida']) || empty($_GET['ida'])) {
    die("Aucune annonce sélectionnée.");
}

$ida  = intval($_GET['ida']);
$stmt = $conn->prepare("SELECT a.*, u.nom, u.prenom FROM annonces a JOIN utilisateurs u ON a.idu = u.idu WHERE a.ida = ?");
$stmt->bind_param("i", $ida);
$stmt->execute();
$result  = $stmt->get_result();
$annonce = $result->fetch_assoc();

if (!$annonce) {
    die("Annonce introuvable.");
}

$est_proprietaire = isset($_SESSION['idu']) && $_SESSION['idu'] == $annonce['idu'];
$est_connecte     = isset($_SESSION['idu']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails de l'annonce</title>
    <style>
        img { max-width: 400px; height: auto; display: block; margin-bottom: 20px; }
        .btn-contacter {
            display: inline-block;
            padding: 10px 20px;
            background-color: #2E2E2E;
            color: #FFE066;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 15px;
        }
        .btn-contacter:hover { background-color: #FF6F61; }
        .info-vendeur {
            margin-top: 20px;
            padding: 12px 16px;
            background: #f5f5f5;
            border-radius: 8px;
            display: inline-block;
        }
    </style>
</head>
<body>

<h1><?= htmlspecialchars($annonce['titre']) ?></h1>
<img src="uploads/<?= htmlspecialchars($annonce['image']) ?>" alt="Image de l'annonce">
<p><strong>Prix :</strong> <?= htmlspecialchars($annonce['prix']) ?> €</p>
<p><strong>Catégorie :</strong> <?= htmlspecialchars($annonce['categorie']) ?></p>
<p><strong>Description :</strong> <?= nl2br(htmlspecialchars($annonce['description'])) ?></p>
<p><strong>Publié le :</strong> <?= htmlspecialchars($annonce['date_publication']) ?></p>

<div class="info-vendeur">
    👤 <strong>Vendeur :</strong> <?= htmlspecialchars($annonce['prenom'] . ' ' . $annonce['nom']) ?>
</div>

<br>

<?php if ($est_proprietaire): ?>
    <p><em>C'est votre annonce.</em></p>
<?php elseif ($est_connecte): ?>
    <a href="details_messages.php?ida=<?= $ida ?>" class="btn-contacter">
        💬 Contacter l'annonceur
    </a>
<?php else: ?>
    <a href="connexion.php" class="btn-contacter">
        🔒 Connectez-vous pour contacter l'annonceur
    </a>
<?php endif; ?>

<br><br>
<a href="index.php">⬅ Retour aux annonces</a>

</body>
</html>
