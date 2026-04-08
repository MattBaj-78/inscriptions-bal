<?php
require __DIR__ . '/../config/init.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$csrf = $_GET['csrf'] ?? '';
if ($id <= 0 || !verify_csrf($csrf)) {
    http_response_code(400);
    echo "Requête invalide.";
    exit;
}

$stmt = $db->prepare("DELETE FROM inscriptions WHERE id=?");
$stmt->execute([$id]);

header("Location: dashboard.php");
exit;
?>
