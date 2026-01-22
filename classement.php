<?php

require 'config/database.php';

$sql = "
SELECT 
    e.id,
    e.nom AS equipe,
    e.logo AS logo,
    SUM((e.id = m.equipe1_id AND m.score1 > m.score2) OR
        (e.id = m.equipe2_id AND m.score2 > m.score1)) AS victoires,
    SUM((e.id = m.equipe1_id AND m.score1 = m.score2) OR
        (e.id = m.equipe2_id AND m.score2 = m.score1)) AS nuls,
    SUM((e.id = m.equipe1_id AND m.score1 < m.score2) OR
        (e.id = m.equipe2_id AND m.score2 < m.score1)) AS defaites,
    SUM(CASE WHEN e.id = m.equipe1_id THEN m.score1
             WHEN e.id = m.equipe2_id THEN m.score2
        END) AS buts_marques,
    SUM(CASE WHEN e.id = m.equipe1_id THEN m.score2
             WHEN e.id = m.equipe2_id THEN m.score1
        END) AS buts_encaisse,
    SUM((e.id = m.equipe1_id AND m.score1 > m.score2) OR
        (e.id = m.equipe2_id AND m.score2 > m.score1)) * 3 +
    SUM((e.id = m.equipe1_id AND m.score1 = m.score2) OR
        (e.id = m.equipe2_id AND m.score2 = m.score1)) AS points
FROM equipes e
LEFT JOIN matchs m ON e.id = m.equipe1_id OR e.id = m.equipe2_id
GROUP BY e.id
ORDER BY points DESC, buts_marques DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classement - LeagueDash</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="header">
    <div class="logo">⚽ LeagueDash</div>
    <nav class="menu">
        <a href="index.php">Dashboard</a>
        <a href="classement.php" class="active">Classement</a>
        <a href="stats_joueurs.php">Joueurs</a>
        <a href="calendrier.php">Calendrier</a>
    </nav>
</header>

<main class="container">

    <section class="hero">
        <h1>Classement</h1>
        <p>Classement général des équipes du championnat</p>
    </section>

    <section class="cards">
        <?php
        $rank = 1;
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
               
                $gradient = ($rank % 3 == 1) ? "gradient-blue" : (($rank % 3 == 2) ? "gradient-purple" : "gradient-orange");

                echo "<a href='#' class='card $gradient'>";
                
              
                echo "<img class='logo' src='images/equipes/{$row['logo']}' alt='{$row['equipe']}' style='width:50px;height:50px;border-radius:50%;margin-bottom:10px;'>";
                
              
                echo "<h3>$rank. {$row['equipe']}</h3>";
                
               
                echo "<p>Victoires : {$row['victoires']}</p>";
                echo "<p>Nuls : {$row['nuls']}</p>";
                echo "<p>Défaites : {$row['defaites']}</p>";
                echo "<p>Points : {$row['points']}</p>";
                
                echo "</a>";
                $rank++;
            }
        } else {
            echo "<p style='color:#fff;'>Aucune donnée disponible</p>";
        }
        ?>
    </section>

</main>

</body>
</html>
