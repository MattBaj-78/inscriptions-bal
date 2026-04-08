<?php
require __DIR__ . '/../config/init.php';
require_admin();

if (!isset($_POST['csrf_token']) || !verify_csrf($_POST['csrf_token'])) {
    http_response_code(400);
    echo "Jeton CSRF invalide.";
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$nom = trim((string)($_POST['nom'] ?? ''));
$prenom = trim((string)($_POST['prenom'] ?? ''));
$email = trim((string)($_POST['email_parent'] ?? ''));
$autorisation = isset($_POST['autorisation']) ? 1 : 0;
$apporte = !empty($_POST['apporte']) ? json_encode(array_values($_POST['apporte'])) : null;

if ($id <= 0 || $nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo "Données invalides.";
    exit;
}

$stmt = $db->prepare("UPDATE inscriptions SET nom=?, prenom=?, email_parent=?, autorisation=?, apporte=? WHERE id=?");
$stmt->execute([$nom, $prenom, $email, $autorisation, $apporte, $id]);

header("Location: dashboard.php");
exit;
?>
