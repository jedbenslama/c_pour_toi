<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('../Model/pdo.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['prenom']) && isset($_POST['nom'])) {

    $prenom = trim($_POST['prenom']);
    $nom = trim($_POST['nom']);
    
    // 3 + bonus de la partie 3
    $classe_id = isset($_POST['classe_id']) ? intval($_POST['classe_id']) : 1;

    if (!empty($prenom) && !empty($nom)) {
        $req = $pdo->prepare("INSERT INTO etudiants (prenom, nom, classe_id) VALUES (:prenom, :nom, :classe_id)");
        $req->execute([
            'prenom' => $prenom,
            'nom' => $nom,
            'classe_id' => $classe_id
        ]);

        echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Nouvel étudiant</title>';
        echo '<style>body{font-family:Arial,sans-serif;max-width:600px;margin:50px auto;padding:0 20px;}';
        echo '.success{color:green;font-weight:bold;} a{color:#3498db;}</style></head><body>';
        echo '<p class="success">L\'étudiant "' . htmlspecialchars($prenom) . ' ' . htmlspecialchars($nom) . '" a bien été ajouté !</p>';
        echo '<a href="../index.php">← Retour à la page d\'accueil</a>';
        echo '</body></html>';
    } else {
        echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Erreur</title>';
        echo '<style>body{font-family:Arial,sans-serif;max-width:600px;margin:50px auto;padding:0 20px;}';
        echo '.error{color:red;font-weight:bold;} a{color:#3498db;}</style></head><body>';
        echo '<p class="error">Erreur : le nom et le prénom ne peuvent pas être vides.</p>';
        echo '<a href="../index.php">← Retour à la page d\'accueil</a>';
        echo '</body></html>';
    }

} else {
    header('Location: ../index.php');
    exit;
}
