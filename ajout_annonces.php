<?php
session_start();
include('bd.php'); // ← Connexion à la BDD

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['idu'])) {
    header("Location: connexion.php");
    exit();
}

$idu = $_SESSION['idu'];
$erreur = "";

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre      = trim($_POST['titre']);
    $prix       = floatval($_POST['prix']);
    $description = trim($_POST['description']);
    $categorie  = trim($_POST['categorie']);

    // Vérifier qu'une image a été uploadée
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $nom_image    = time() . "_" . basename($_FILES['image']['name']); // nom unique
        $tmp_name     = $_FILES['image']['tmp_name'];
        $chemin_upload = 'uploads/' . $nom_image;

        // Créer le dossier uploads s'il n'existe pas
        if (!is_dir('uploads')) {
            mkdir('uploads', 0755, true);
        }

        if (move_uploaded_file($tmp_name, $chemin_upload)) {
            $sql  = "INSERT INTO annonces (idu, titre, prix, description, categorie, image, date_publication) 
                     VALUES (?, ?, ?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isdsss", $idu, $titre, $prix, $description, $categorie, $nom_image);
            $stmt->execute();

            header("Location: mes_annonces.php");
            exit();
        } else {
            $erreur = "Erreur lors de l'upload de l'image.";
        }
    } else {
        $erreur = "Veuillez sélectionner une image valide.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une annonce</title>
    <link rel="stylesheet" href="style_annonces.css">
</head>
<body>
<h1>Publier une nouvelle annonce</h1>

<?php if (!empty($erreur)) echo "<p style='color:red;'>$erreur</p>"; ?>

<form action="" method="post" enctype="multipart/form-data">
    <label>Titre :</label>
    <input type="text" name="titre" required><br><br>

    <label>Prix :</label>
    <input type="number" step="0.01" name="prix" required><br><br>

    <label>Description :</label><br>
    <textarea name="description" rows="5" required></textarea><br><br>

    <label>Catégorie :</label>
    <select name="categorie" required>
        <option value="Informatique">Informatique</option>
        <option value="Vêtements">Vêtements</option>
        <option value="Maison">Maison</option>
        <option value="Téléphones">Téléphones</option>
        <option value="Auto">Auto</option>
        <option value="Gaming">Gaming</option>
    </select><br><br>

    <label>Image :</label>
    <input type="file" name="image" accept="image/*" required><br><br>

    <button type="submit">Publier</button>
</form>
</body>
</html>
