<?php
session_start();
include('bd.php');

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $mail = trim($_POST['mail']);
    $mdp  = $_POST['mdp'];

    $stmt = $conn->prepare("SELECT * FROM utilisateurs WHERE mail = ?");
    $stmt->bind_param("s", $mail);
    $stmt->execute();
    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();

    if ($user && password_verify($mdp, $user['mdp'])) {
        $_SESSION['idu'] = $user['idu'];
        $_SESSION['nom'] = $user['nom'];
        header("Location: index.php");
        exit();
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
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
    <h2>Connexion</h2>

    <?php if (!empty($erreur)): ?>
        <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="POST">
        Email : <input type="email" name="mail" required><br><br>
        Mot de passe : <input type="password" name="mdp" required><br><br>
        <button type="submit">Se connecter</button><br><br>
        <a href="inscription.php">Pas encore de compte ? Inscrivez-vous</a>
    </form>
</div>
</body>
</html>
