<?php
// Usage: php set_admin_password.php [newpassword]
require __DIR__ . '/../config/init.php';

$new = $argv[1] ?? bin2hex(random_bytes(8));
$hash = password_hash($new, PASSWORD_DEFAULT);

$stmt = $db->prepare('SELECT COUNT(*) FROM admins WHERE username = ?');
$stmt->execute(['admin']);
$exists = $stmt->fetchColumn();
if ($exists) {
    $up = $db->prepare('UPDATE admins SET password = ? WHERE username = ?');
    $up->execute([$hash, 'admin']);
} else {
    $ins = $db->prepare('INSERT INTO admins (username, password) VALUES (?, ?)');
    $ins->execute(['admin', $hash]);
}

echo "Nouveau mot de passe pour 'admin': $new\n";
?>
