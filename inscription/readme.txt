(The file `/workspaces/codespaces-blank/inscription/readme.txt` exists, but is empty)
Projet d'inscription simple

Instructions rapides:

- Générer la base et les tables (SQLite):
	Exécuter `php create_db.php` depuis le dossier `inscription/`.

- Admin par défaut:
	utilisateur: `admin`  mot de passe: `changeme` (changer après première connexion)

- Démarrer un serveur local pour tester:
	`php -S localhost:8000 -t .`

Notes:
- Les formulaires utilisent un token CSRF; les pages admin exigent une connexion.
- Les apports sont stockés en JSON dans la colonne `apporte`.

- Travail à faire :
	- Intégrer le blason de la ville de Villiers-Saint-Frédéric
	- Retravailler le style du formulaire et de la partie administrateur
	- Coder un maximum de contrôle : doublon, champs obligatoires, attaques (CSRF, XSS, ...)
	- Intégrer une partie "Présentation de la soirée"
	- Voir pour un mail de rappel pour la soirée
