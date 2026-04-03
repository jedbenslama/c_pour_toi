<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('../Model/pdo.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {

    $id = intval($_POST['id']);
    $prenom = trim($_POST['prenom']);
    $nom = trim($_POST['nom']);
    $classe_id = isset($_POST['classe_id']) ? intval($_POST['classe_id']) : 1;

    if (!empty($prenom) && !empty($nom)) {
        // 1 de la partie 4
        $req = $pdo->prepare("UPDATE etudiants SET prenom = :prenom, nom = :nom, classe_id = :classe_id WHERE id = :id");
        $req->execute([
            'prenom' => $prenom,
            'nom' => $nom,
            'classe_id' => $classe_id,
            'id' => $id
        ]);

        // Rediriger vers l'index après modification
        header('Location: ../index.php');
        exit;
    }
}

// 2 de la partie 4
if (!isset($_GET['id'])) {
    header('Location: ../index.php');
    exit;
}

$id = intval($_GET['id']);

// 3 de la partie 4
$req = $pdo->prepare("SELECT * FROM etudiants WHERE id = :id");
$req->execute(['id' => $id]);
$etudiant = $req->fetch();

if (!$etudiant) {
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Erreur</title>';
    echo '<style>body{font-family:Arial,sans-serif;max-width:600px;margin:50px auto;padding:0 20px;}';
    echo '.error{color:red;font-weight:bold;} a{color:#3498db;}</style></head><body>';
    echo '<p class="error">Erreur : Étudiant introuvable.</p>';
    echo '<a href="../index.php">← Retour à la page d\'accueil</a>';
    echo '</body></html>';
    exit;
}

$reqClasses = $pdo->query("SELECT * FROM classes");
$classes = $reqClasses->fetchAll(); // on utilisera ça avec un foreach pour le bonus
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un étudiant</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 0 20px; }
        h1 { color: #2c3e50; }
        form { background: #ecf0f1; padding: 20px; border-radius: 5px; }
        label { display: block; margin: 10px 0 5px; font-weight: bold; }
        input[type="text"], select { padding: 8px; width: 100%; box-sizing: border-box; margin-bottom: 10px; border: 1px solid #bdc3c7; border-radius: 3px; }
        input[type="submit"] { background-color: #e67e22; color: white; padding: 10px 25px; border: none; border-radius: 3px; cursor: pointer; }
        input[type="submit"]:hover { background-color: #d35400; }
        a { color: #3498db; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h1>Modifier l'étudiant</h1>

<!-- 4 de la partie 4 -->
<form action="modif_etudiant.php" method="POST">
    <input type="hidden" name="id" value="<?= $etudiant['id'] ?>">
    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom" required value="<?= htmlspecialchars($etudiant['prenom']) ?>">
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" required value="<?= htmlspecialchars($etudiant['nom']) ?>">
    <!-- Bonus de la partie 4 -->
    <label for="classe_id">Classe :</label>
    <select id="classe_id" name="classe_id">
        <?php foreach ($classes as $classe): ?>
        <option value="<?= $classe['id'] ?>" <?= ($classe['id'] == $etudiant['classe_id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($classe['libelle']) ?>
        </option>
        <?php endforeach; ?>
    </select>
    
    <input type="submit" value="Modifier">
</form>

<br>
<a href="../index.php">← Retour à la page d'accueil</a>

</body>
</html>
