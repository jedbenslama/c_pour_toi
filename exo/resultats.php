<?php
    // Afficher les erreurs à l'écran
    ini_set('display_errors', 1);
    // Afficher les erreurs et les avertissements
    error_reporting(E_ALL);
    ob_start();
?>
<?php 
if(isset($_GET["prenom"]) && isset($_GET["nom"])){
    if($_GET["nom"]!="" && $_GET["prenom"]!=""){
        echo "vous etes ".htmlspecialchars($_GET['prenom'])." ".htmlspecialchars($_GET["nom"]);
    }
}elseif(
    isset($_POST["prenom"])
    &&
    isset($_POST["nom"])
    &&
    isset($_POST["age"])
    &&
    isset($_POST["sexe"])
    &&
    isset($_POST["statutmarital"])
    
    ){
    if($_POST["nom"]!="" && $_POST["prenom"]!="" && $_POST["age"]!="" && $_POST["sexe"]!="" && $_POST["statutmarital"]!=""){

        if((date("H") >= 19 && date("i")>0) || date("H") > 19){
            echo "Bonsoir ";
        }else{
            echo "Bonjour ";
        }
        try {
            $age=intval($_POST["age"]);
        } catch (\Throwable $th) {
            $age=0;
        }
        $isMariee=intval($_POST["statutmarital"]);

        if($age >= 18){
            if($_POST["sexe"]=="M" || $_POST["sexe"]=="m"){
                echo "monsieur";
            }
            elseif($isMariee==1 || $age>40){
                echo "madame";
            }
            else{
                echo "mademoiselle";
            }
        }else{
            if($_POST["sexe"]=="M" || $_POST["sexe"]=="m"){
                echo "jeune homme";
            }
            else{
                echo "jeune fille";
            }
        }

        echo " vous etes ".htmlspecialchars($_POST['prenom'])." ".htmlspecialchars($_POST["nom"]);
    }else{
        echo "Pas de prenom + nom + age + sexe + statutmarital";
    }
}else{
    echo "Pas de prenom + nom + age + sexe + statutmarital";
}
?>
<?php $content = ob_get_clean(); ?>
<?php require('../inc/template.php'); ?>