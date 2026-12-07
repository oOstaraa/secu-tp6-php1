


<?php
    $etudiantsNote = array( 'JOHN'=> 9,'BOB'=>15.5,'RAYANE'=>7,'ROSIE'=>13); //Tbaleau associatif vu dans p64 du cours

     function estAdmissible($note){ //fonction qui retourne vrai ou faux selon si admissible
        if($note > 10) {return true;} //si note superieur à 10
        else {return false;}
    }
?>   

    <table border="1">
        <tr>
            <th>Clé</th>
            <th>Valeur</th>
        </tr>
        <?php
            foreach ( $etudiantsNote as $etudiant => $note) { //loop vue dans page 69 du cours
                echo "<tr>";
                    echo "<td>" . $etudiant . "</td>";
                    if(estAdmissible($note)) { echo "<td style=' background-color : rgb(136,248,136);'>" . $note . "</td>"; } //si admissible alors changer couleur en vert
                    else{ echo "<td style=' background-color : rgb(251,173,173);'>" . $note . "</td>"; } //sinon en rouge
                echo "</tr>";
            }
        ?>

       

    </table>
    


