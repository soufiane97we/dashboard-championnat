<?php
require 'config/database.php';

$sql="SELECT j.nom, j.poste, j.numero, j.age, j.nationalite, j.avatar, e.nom AS equipe 
      FROM joueurs j 
      JOIN equipes e ON j.equipe_id = e.id 
      ORDER BY e.nom, j.nom";

$result=$conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stats Joueurs - LeagueDash</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<header class="header">
    <div class="logo">⚽ LeagueDash</div>
    <nav class="menu">
        <a href="index.php">Dashboard</a>
        <a href="classement.php">Classement</a>
        <a href="stats_joueurs.php" class="active">Joueurs</a>
        <a href="calendrier.php">Calendrier</a>
    </nav>
</header>

<main class="container">

<section class="hero">
    <h1>Statistiques des Joueurs</h1>
    <p>Liste complète des joueurs avec leurs informations principales</p>
</section>

<?php
if($result->num_rows > 0){
    echo "<table class='table-joueurs'>
            <tr>
                <th>Avatar</th>
                <th>Nom</th>
                <th>Poste</th>
                <th>Numéro</th>
                <th>Âge</th>
                <th>Nationalité</th>
                <th>Équipe</th>
            </tr>";

    while($row = $result->fetch_assoc()){
        echo "<tr>";
        echo "<td><img class='avatar' src='images/joueurs/{$row['avatar']}' alt='{$row['nom']}'></td>";
        echo "<td>{$row['nom']}</td>";
        echo "<td>{$row['poste']}</td>";
        echo "<td>{$row['numero']}</td>";
        echo "<td>{$row['age']}</td>";
        echo "<td>{$row['nationalite']}</td>";
        echo "<td>{$row['equipe']}</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p style='color:#fff; margin-top:20px;'>Aucun joueur disponible</p>";
}
?>

</main>
</body>
</html>
