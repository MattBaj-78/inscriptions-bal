<?php
// Création de la base SQLite et des tables `inscriptions` et `admins`
try {
    $db = new PDO('sqlite:database/database.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec(
        "CREATE TABLE IF NOT EXISTS inscriptions
        (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nom TEXT NOT NULL,
            prenom TEXT NOT NULL,
            email_parent TEXT NOT NULL,
            autorisation INTEGER DEFAULT 0,
            apporte TEXT,
            date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
        );"
    );

    $db->exec(
        "CREATE TABLE IF NOT EXISTS admins
        (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL
        );"
    );

    // Créer un admin par défaut si aucun n'existe (username: admin, password: changeme)
    $count = $db->query("SELECT COUNT(*) FROM admins")->fetchColumn();
    if ($count == 0) {
        $hash = password_hash('changeme', PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->execute(['admin', $hash]);
    }

    echo "Base de données et tables créées avec succès. Admin par défaut: admin / changeme";
} catch (Exception $e) {
    echo "Erreur lors de la création de la base: " . $e->getMessage();
}
?>
