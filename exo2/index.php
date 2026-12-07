
<?php
// Déclaration du tableau associatif contenant les 6 serveurs

$serveurs = [       //on cree tableau assosiatif vu en cours p64
    "api-01" => ["cpu" => 45, "ram" => 60, "status" => "1"], //chaque nom de serveur est associer a un autre tableau assosiatif des attributs du serveur
    "db-prod" => ["cpu" => 90, "ram" => 75, "status" => "1"],
    "web-01" => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "cache-01" => ["cpu" => 20, "ram" => 35, "status" => "0"],
    "api-02" => ["cpu" => 70, "ram" => 80, "status" => "1"],
    "db-test" => ["cpu" => 55, "ram" => 65, "status" => "0"]
];

// Initialisation des variables 
$total_online_servers = 0;
$somme_scores = 0;
$nombre_serveurs = 0;
$best_serv = "";
$best_score = -1;
?>

<table id="table1" border="1">

    <tr>
        <th>Serveur</th>
        <th>CPU (%)</th>
        <th>RAM (%)</th>
        <th>Status</th>
        <th>Score</th>
        <th>Etat</th>
    </tr>

    <?php
    // Parcours du tableau 
    foreach ($serveurs as $nom => $infos) {

        // Récupération des informations du serveur
        $cpu = $infos["cpu"];
        $ram = $infos["ram"];
        $status = $infos["status"];

        // Calcul du score : 100 - (cpu + ram) / 2
        $score = 100 - ($cpu + $ram) / 2;

        // Détermination de l'état du serveur
        if ($status == "0") {
            $etat = "Offline";
            $couleur = "rgb(200,200,200)";
        }
        else {
            $total_online_servers++;

            // Vérification de l'état critique
            if ($cpu > 85 || $ram > 90) {
                $etat = "Critique";
                $couleur = "rgb(255,180,180)";
            }
            // Vérification du score
            elseif ($score >= 50) {
                $etat = "Normal";
                $couleur = "rgb(180,255,180)";
            }
            else {
                $etat = "Normal";
                $couleur = "rgb(255,220,150)";
            }
        }

        // Calcul de la somme des scores
        $somme_scores += $score;
        $nombre_serveurs++;

        // Recherche du serveur ayant le meilleur score
        if ($score > $best_score) {
            $best_score = $score;
            $best_serv = $nom;
        }
    ?>

    <!-- et maintenant on cree la ligne avec toute les infos -->
    <tr class="row" style="background-color: <?php echo $couleur; ?>;">

        <td class="serveur"><?php echo $nom; ?></td>

        <td class="cpu"><?php echo $cpu; ?></td>

        <td class="ram"><?php echo $ram; ?></td>

        <td class="status"><?php echo $status; ?></td>

        <td class="score"><?php echo $score; ?></td>

        <td class="etat"><?php echo $etat; ?></td>

    </tr>

    <?php
    }
    ?>

</table>

<?php
// Calcul de la moyenne des scores
$moy_scores = $somme_scores / $nombre_serveurs;
?>

<p id="total_online_servers">
    Total des serveurs online : <?php echo $total_online_servers; ?>
</p>

<p id="moy_scores">
    Moyenne des scores : <?php echo round($moy_scores, 2); ?>
</p>

<p id="best_serv">
    Meilleur serveur : <?php echo $best_serv; ?>
    (Score : <?php echo $best_score; ?>)
</p>

</body>
</html>
