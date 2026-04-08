<?php
// Deprecated: utiliser config/init.php à la place. Ce fichier existe pour compatibilité.
try {
    $db = new PDO('sqlite:' . __DIR__ . '/../database/database.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    http_response_code(500);
    echo "Erreur DB";
    exit;
}
?>
