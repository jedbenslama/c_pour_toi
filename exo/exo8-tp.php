<?php ob_start(); ?>

LE CONTENU PRINCIPAL

<?php 
$content=ob_get_clean(); 

require_once("exo8-tp-header.php");
require_once("exo8-tp-main.php");
require_once("exo8-tp-footer.php");

?>
