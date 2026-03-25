<?php
session_start();
include('bd.php');

$erreur  = "";
$succes  = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $prenom = htmlspecialchars(trim($_POST['prenom']));
    $nom    = htmlspecialchars(trim($_POST['nom']));
    $mail   = htmlspecialchars(trim($_POST['mail']));
    $mdp    = $_POST['mdp'];
    $hash   = password_hash($mdp, PASSWORD_DEFAULT);

    // Vérifier si l'email existe déjà
    $check = $conn->prepare("SELECT idu FROM utilisateurs WHERE mail = ?");
    $check->bind_param("s", $mail);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $erreur = "Cet email est déjà utilisé.";
    } else {
        $stmt = $conn->prepare("INSERT INTO utilisateurs (prenom, nom, mail, mdp) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $prenom, $nom, $mail, $hash);
        $stmt->execute();

        // Redirection directe vers la connexion
        header("Location: connexion.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <style>
        body{display:flex;justify-content:center;align-items:center;height:100vh;margin:0;background:#F4FFFD;font-family:sans-serif}
        .form-container{background:#FFE066;padding:25px;border-radius:10px;width:300px;text-align:center;box-shadow:0 5px 15px rgba(0,0,0,0.2)}
        .form-container h2{color:#2E2E2E;margin-bottom:15px}
        .form-container input{width:100%;padding:10px;margin:8px 0;border-radius:5px;border:1px solid #2E2E2E;outline:none;box-sizing:border-box}
        .form-container input:focus{border-color:#00C2A8}
        .form-container button{width:100%;padding:10px;margin:8px 0;border:none;border-radius:5px;background:#2E2E2E;color:#FFE066;cursor:pointer}
        .form-container button:hover{background:#FF6F61}
        .form-container a{display:block;margin-top:10px;color:#2E2E2E;text-decoration:none}
        .form-container a:hover{color:#00C2A8}
        .erreur{color:red;margin-bottom:10px;}
    </style>
</head>
<body>
<div class="form-container">
    <h2>Inscription</h2>

    <?php if (!empty($erreur)): ?>
        <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        Nom : <input type="text" name="nom" required><br><br>
        Prénom : <input type="text" name="prenom" required><br><br>
        Email : <input type="email" name="mail" required><br><br>
        Mot de passe : <input type="password" name="mdp" required><br><br>
        <button type="submit">S'inscrire</button><br><br>
        <a href="connexion.php">Déjà un compte ? Connectez-vous</a>
    </form>
</div>
</body>
</html>
