 <?php
    // Afficher les erreurs à l'écran
    ini_set('display_errors', 1);
    // Afficher les erreurs et les avertissements
    error_reporting(E_ALL);
    ob_start();
?>

    <h1>Exercices - Les boucles</h1>
    <h2>Exercice 1 :</h2>
    <p>             
      Le but de l'exercice est de faire un décompte pour souhaiter la bonne année ! <br>
      Le résultat attendu est le suivant : <br/>
      5! <br/>
      4! <br/>
      3! <br/>
      2! <br/>
      1! <br/>
      BONNE ANNÉE !!!   <br/><br/>

      1) Faire afficher le message souhaité sans l'utilisation de boucles
      2) Faire afficher le message souhaité grâce à la boucle WHILE
      3) Faire la même boucle mais avec un FOR
    </p>

    <strong>Résultat :</strong>
<br>
    <?php
        for($num=0; $num<5; $num++){
            echo 5-$num."!<br>";
        }
        echo "BONNE ANNÉE !!!";
    ?>

     
    <h2>Exercice 2 :</h2>
    <p>        
        Faire un programme qui permet de calculer la somme des X premiers nombres<br>
        Pour cela, il faudra créer une variable <code>$x</code> et une variable <code>$somme</code> et bien évidemment une boucle !<br>

        1) Faire afficher le message suivant :<br>
        1 + 2 + 3 + 4 + 5 + 6 + ... + <code>$x</code><br>

        2) Faire en sorte d'afficher la même phrase que le 1) mais avec le résultat de cette somme :<br>
        1 + 2 + 3 + 4 + 5 + 6 + ... + <code>$x</code> = <code>$somme</code>
    </p>

    <strong>Résultat :</strong>

    <?php
    $resultat=1;
    echo "1";
    for($num=2; $num<10; $num++){
        echo " + $num";
        $resultat+=$num;
    }
    echo " = <code>$resultat</code>";
    ?>

    <h2>Exercice 3 :</h2>
    <p>        
        Le but du programme suivant sera de faire afficher la table de multiplication des chiffres 1 à 3, il faudra alors utliser une boucle dans une boucle !<br>
        Le résultat attendu sera par exemple : <br> 
        1*1 = 1<br>
        1*2 = 2<br>
        etc  1*(3...9) = ...<br>
        1*9 = 9<br>
        2*1= 2<br>
        2*2= 4<br>
        etc  2*(3...9) = ...<br>
        3*1= 3<br>
        3*2= 6<br>
        etc  3*(3...9) = ...<br>
        
    </p>

    <strong>Résultat :</strong>
<br>
    <?php

    for($nombre=1; $nombre<=3; $nombre++){
        for($iter=1; $iter<10; $iter++){
            echo "$nombre*$iter = ".$nombre*$iter."<br>";
        }
    }

    ?>



<?php $content = ob_get_clean(); ?>

<?php require('../inc/template.php'); ?>