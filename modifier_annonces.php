<?php
session_start();
include('bd.php');

if (!isset($_SESSION['idu'])) {
    header("Location: connexion.php");
    exit();
}

$id = isset($_GET['ida']) ? intval($_GET['ida']) : 0;

if (isset($_POST['update'])) {
    $titre       = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $prix        = floatval($_POST['prix']);

    if (!empty($_FILES['image']['name'])) {
        // Nouveau nom unique pour éviter les conflits
        $imageNom = time() . "_" . basename($_FILES['image']['name']);

        if (!is_dir('uploads')) {
            mkdir('uploads', 0755, true);
        }

        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageNom);

        $stmt = $conn->prepare("UPDATE annonces SET titre=?, description=?, prix=?, image=? WHERE ida=?");
        $stmt->bind_param("ssdsi", $titre, $description, $prix, $imageNom, $id);
    } else {
        $stmt = $conn->prepare("UPDATE annonces SET titre=?, description=?, prix=? WHERE ida=?");
        $stmt->bind_param("ssdi", $titre, $description, $prix, $id);
    }

    if ($stmt->execute()) {
        header("Location: mes_annonces.php?success=1");
        exit();
    } else {
        $erreur = "Erreur lors de la mise à jour.";
    }
}

// Récupérer les données actuelles de l'annonce
$stmt2 = $conn->prepare("SELECT * FROM annonces WHERE ida = ?");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$result = $stmt2->get_result();
$data   = $result->fetch_assoc();

if (!$data) {
    die("Annonce introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier l'annonce</title>
    <link rel="stylesheet" href="style_annonces.css">
</head>
<body>

<h1>Modifier l'annonce</h1>

<?php if (!empty($erreur)) echo "<p style='color:red;'>$erreur</p>"; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Titre :</label>
    <input type="text" name="titre" value="<?= htmlspecialchars($data['titre']) ?>" required><br><br>

    <label>Description :</label><br>
    <textarea name="description" rows="5" required><?= htmlspecialchars($data['description']) ?></textarea><br><br>

    <label>Prix :</label>
    <input type="number" step="0.01" name="prix" value="<?= htmlspecialchars($data['prix']) ?>" required><br><br>

    <label>Image actuelle :</label><br>
    <img src="uploads/<?= htmlspecialchars($data['image']) ?>" width="150" alt="Image actuelle"><br><br>

    <label>Nouvelle image (optionnel) :</label>
    <input type="file" name="image" accept="image/*"><br><br>

    <button type="submit" name="update">Enregistrer les modifications</button>
</form>

<br>
<a href="mes_annonces.php">⬅ Retour à mes annonces</a>

</body>
</html>
