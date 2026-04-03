<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('../Model/pdo.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['libelle'])) {

    $libelle = trim($_POST['libelle']);

    if (!empty($libelle)) {
        $req = $pdo->prepare("INSERT INTO matiere (lib) VALUES (:libelle)");
        $req->execute(['libelle' => $libelle]);

        echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Nouvelle matière</title>';
        echo '<style>body{font-family:Arial,sans-serif;max-width:600px;margin:50px auto;padding:0 20px;}';
        echo '.success{color:green;font-weight:bold;} a{color:#3498db;}</style></head><body>';
        echo '<p class="success">La matière "' . htmlspecialchars($libelle) . '" a bien été ajoutée !</p>';
        echo '<a href="../index.php">← Retour à la page d\'accueil</a>';
        echo '</body></html>';
    } else {
        echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Erreur</title>';
        echo '<style>body{font-family:Arial,sans-serif;max-width:600px;margin:50px auto;padding:0 20px;}';
        echo '.error{color:red;font-weight:bold;} a{color:#3498db;}</style></head><body>';
        echo '<p class="error">Erreur : le libellé ne peut pas être vide.</p>';
        echo '<a href="../index.php">← Retour à la page d\'accueil</a>';
        echo '</body></html>';
    }

} else {
    header('Location: ../index.php');
    exit;
}
