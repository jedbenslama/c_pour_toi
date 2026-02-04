<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/vendor.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/style.css">
    <title>Document</title>
</head>
<header class="s-header header">

         <div class="header__logo">
             <a class="logo" href="index.php">
                 <p>Cours PHP</p>
             </a>
         </div> <!-- end header__logo -->



         <a class="header__toggle-menu" href="#0" title="Menu"><span>Menu</span></a>
         <nav class="header__nav-wrap">

             <h2 class="header__nav-heading h6">Navigate to</h2>

             <ul class="header__nav">
                 <li class="current"><a href="../index.php" title="">Home</a></li>
                 <li class="has-children">
                     <a href="#0" title="">Chapitres</a>
                     <ul class="sub-menu">
                     <?php for($i=1; $i<=10; $i++){ ?>
                         <li><a href="../chap/chap<?= $i ?>.php">Chapitre <?= $i ?></a></li>
                         <?php } ?>
                     </ul>
                 </li>
                 <li class="has-children">
                     <a href="#0" title="">Exercices</a>
                     <ul class="sub-menu">
                     <?php for($i=1; $i<=10; $i++){ ?>
                        <li><a href="../exo/exo<?= $i ?>.php">Exercice <?= $i ?></a></li>
                         <?php } ?>

                     </ul>
                 </li>

             </ul> <!-- end header__nav -->

             <a href="#0" title="Close Menu" class="header__overlay-close close-mobile-menu">Close</a>

         </nav>

</header>