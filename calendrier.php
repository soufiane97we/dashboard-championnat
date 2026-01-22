<?php

require 'config/database.php';



$sql = "
SELECT 
    m.date_match,
    e1.nom AS equipe1,
    e1.logo AS logo1,
    m.score1,
    m.score2,
    e2.nom AS equipe2,
    e2.logo AS logo2
FROM matchs m
JOIN equipes e1 ON m.equipe1_id = e1.id
JOIN equipes e2 ON m.equipe2_id = e2.id
ORDER BY m.date_match ASC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calendrier - LeagueDash</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="header">
    <div class="logo">⚽ LeagueDash</div>
    <nav class="menu">
        <a href="index.php">Dashboard</a>
        <a href="classement.php">Classement</a>
        <a href="stats_joueurs.php">Joueurs</a>
        <a href="calendrier.php" class="active">Calendrier</a>
    </nav>
</header>

<main class="container">

<section class="hero">
    <h1>Calendrier des matchs</h1>
    <p>Consultez les matchs du championnat sous forme de tableau et de cartes</p>
</section>

<?php
$matches = []; 

if ($result->num_rows > 0) {
    echo "<h2>Tableau des matchs</h2>";
    echo "<table class='table-matchs'>
            <tr>
                <th>Date</th>
                <th>Équipe 1</th>
                <th>Score</th>
                <th>Équipe 2</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['date_match']}</td>";
        echo "<td><img class='logo' src='images/equipes/{$row['logo1']}' alt='{$row['equipe1']}'>{$row['equipe1']}</td>";
        echo "<td>{$row['score1']} - {$row['score2']}</td>";
        echo "<td><img class='logo' src='images/equipes/{$row['logo2']}' alt='{$row['equipe2']}'>{$row['equipe2']}</td>";
        echo "</tr>";

        $matches[] = $row; 
    }

    echo "</table>";
} else {
    echo "<p class='no-match'>Aucun match disponible</p>";
}
?>

<section class="cards-matchs">

<?php
foreach($matches as $row){
    echo "<div class='card-match'>";
    echo "<p>Date : {$row['date_match']}</p>";
    echo "<div class='team'><img class='logo' src='images/equipes/{$row['logo1']}' alt='{$row['equipe1']}'><span>{$row['equipe1']}</span></div>";
    echo "<h3>{$row['score1']} - {$row['score2']}</h3>";
    echo "<div class='team'><img class='logo' src='images/equipes/{$row['logo2']}' alt='{$row['equipe2']}'><span>{$row['equipe2']}</span></div>";
    echo "</div>";
}
?>
</section>

</main>
</body>
</html>
