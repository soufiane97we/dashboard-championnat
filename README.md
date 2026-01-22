# Dashboard Championnat

Une application web pour suivre les équipes, les joueurs et les matchs d'un championnat de football en temps réel. 
Elle permet de consulter le classement général, les statistiques des joueurs et le calendrier des matchs.
## Installation

1. Installer XAMPP (ou WAMP) sur votre ordinateur.
2. Lancer Apache et MySQL.
3. Ouvrir phpMyAdmin (http://localhost/phpmyadmin).
4. Créer une base de données : leaguedashboard.
5. Importer le fichier SQL : sql/leaguedashboard.sql.
6. Vérifier la connexion dans config/database.php.

## Pages disponibles

- index.php : Dashboard général
- classement.php : Classement des équipes
- stats_joueurs.php : Stats des joueurs
- calendrier.php : Calendrier des matchs 