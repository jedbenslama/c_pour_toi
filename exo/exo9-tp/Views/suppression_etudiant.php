<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('../Model/pdo.php');

// 2 de la partie 5
if (!isset($_GET['id'])) {
    header('Location: ../index.php');
    exit;
}

$id = intval($_GET['id']);

// 3 de la partie 5
$req = $pdo->prepare("SELECT * FROM etudiants WHERE id = :id");
$req->execute(['id' => $id]);
$etudiant = $req->fetch();

if (!$etudiant) {
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Erreur</title>';
    echo '<style>body{font-family:Arial,sans-serif;max-width:600px;margin:50px auto;padding:0 20px;}';
    echo '.error{color:red;font-weight:bold;} a{color:#3498db;}</style></head><body>';
    echo '<p class="error">Erreur : Étudiant introuvable (id: ' . $id . ').</p>';
    echo '<a href="../index.php">← Retour à la page d\'accueil</a>';
    echo '</body></html>';
    exit;
}

// 1 de la partie 5
$reqDelete = $pdo->prepare("DELETE FROM etudiants WHERE id = :id");
$result = $reqDelete->execute(['id' => $id]);

if ($result) {
    // 4 + bonus de la partie 5
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Suppression</title>';
    echo '<meta http-equiv="refresh" content="2;url=../index.php">';
    echo '<style>body{font-family:Arial,sans-serif;max-width:600px;margin:50px auto;padding:0 20px;}';
    echo '.success{color:green;font-weight:bold;} a{color:#3498db;}</style></head><body>';
    echo '<p class="success">Suppression de l\'étudiant "' . htmlspecialchars($etudiant['prenom']) . ' ' . htmlspecialchars($etudiant['nom']) . '" réussie !</p>';
    echo '<p>Redirection automatique dans 2 secondes...</p>';
    echo '<a href="../index.php">← Retour à la page d\'accueil</a>';
    echo '</body></html>';
} else {
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Erreur</title>';
    echo '<style>body{font-family:Arial,sans-serif;max-width:600px;margin:50px auto;padding:0 20px;}';
    echo '.error{color:red;font-weight:bold;} a{color:#3498db;}</style></head><body>';
    echo '<p class="error">Erreur lors de la suppression.</p>';
    echo '<a href="../index.php">← Retour à la page d\'accueil</a>';
    echo '</body></html>';
}
