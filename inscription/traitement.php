<?php
require __DIR__ . '/config/init.php';

// Vérifier CSRF
if (!isset($_POST['csrf_token']) || !verify_csrf($_POST['csrf_token'])) {
    http_response_code(400);
    echo "Jeton CSRF invalide.";
    exit;
}

$nom = trim((string)($_POST['nom'] ?? ''));
$prenom = trim((string)($_POST['prenom'] ?? ''));
$email = trim((string)($_POST['email_parent'] ?? ''));
$autorisation = isset($_POST['autorisation']) ? 1 : 0;
$apporte = !empty($_POST['apporte']) ? json_encode(array_values($_POST['apporte'])) : null;

// Validation basique
if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo "Données invalides.";
    exit;
}

$stmt = $db->prepare("INSERT INTO inscriptions (nom, prenom, email_parent, autorisation, apporte) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$nom, $prenom, $email, $autorisation, $apporte]);

header("Location: merci.php");
exit;
?>
