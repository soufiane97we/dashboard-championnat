
<?php

require 'config/database.php';
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LeagueDash</title>
  <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<header class="header">
    <div class="logo">⚽ LeagueDash</div>
    <nav class="menu">
        <a href="index.php" class="active">Dashboard</a>
        <a href="classement.php">Classement</a>
        <a href="stats_joueurs.php">Joueurs</a>
        <a href="calendrier.php">Calendrier</a>
    </nav>
</header>

<main class="container">
    <section class="hero">
        <h1>League Dashboard</h1>
        <p>Analyse, statistiques et suivi du championnat en temps réel</p>
    </section>

    <section class="cards">
        <a href="classement.php" class="card gradient-blue">
            <h3>Classement</h3>
            <p>Classement général des équipes</p>
        </a>
        <a href="stats_joueurs.php" class="card gradient-purple">
            <h3>Stats Joueurs</h3>
            <p>Performances individuelles</p>
        </a>
        <a href="calendrier.php" class="card gradient-orange">
            <h3>Calendrier</h3>
            <p>Matchs joués et à venir</p>
        </a>
    </section>
</main>

</body>
</html>
