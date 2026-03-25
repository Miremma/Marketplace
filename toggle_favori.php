<?php
session_start();
include('bd.php');

if (!isset($_SESSION['idu'])) {
    // Appel AJAX → JSON, sinon redirect
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter.']);
    } else {
        header("Location: connexion.php");
    }
    exit();
}

$idu = intval($_SESSION['idu']);

// Accepte GET (?ida=) ou POST (ida=)
$ida = intval($_POST['ida'] ?? $_GET['ida'] ?? 0);

if ($ida <= 0) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'ID invalide.']);
    } else {
        header("Location: liste_annonces.php");
    }
    exit();
}

// Vérifier si déjà en favoris
$stmt = $conn->prepare("SELECT idf FROM favoris WHERE idu = ? AND ida = ?");
$stmt->bind_param("ii", $idu, $ida);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Retirer des favoris
    $stmt2 = $conn->prepare("DELETE FROM favoris WHERE idu = ? AND ida = ?");
    $stmt2->bind_param("ii", $idu, $ida);
    $stmt2->execute();
    $action = 'removed';
} else {
    // Ajouter aux favoris
    $stmt2 = $conn->prepare("INSERT INTO favoris (idu, ida) VALUES (?, ?)");
    $stmt2->bind_param("ii", $idu, $ida);
    $stmt2->execute();
    $action = 'added';
}

// Réponse JSON (appel AJAX) ou redirect (formulaire classique)
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'action' => $action]);
} else {
    $redirect = $_POST['redirect'] ?? 'liste_annonces.php';
    header("Location: " . $redirect);
}
exit();
?>
