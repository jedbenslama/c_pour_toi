<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('Model/pdo.php');

// 1 de la partie 2
$reqEtudiants = $pdo->query("SELECT * FROM etudiants");
$etudiants = $reqEtudiants->fetchAll();

// 2 de la partie 2
$reqClasses = $pdo->query("SELECT * FROM classes");
$classes = $reqClasses->fetchAll();

// 3 de la partie 2
$reqProfs = $pdo->query("SELECT * FROM professeurs");
$professeurs = $reqProfs->fetchAll();

// bonus de la partie 2
$reqProfsDetails = $pdo->query("
    SELECT professeurs.id, professeurs.prenom, professeurs.nom, 
           matiere.lib AS matiere, classes.libelle AS classe
    FROM professeurs
    INNER JOIN matiere ON professeurs.id_matiere = matiere.id
    INNER JOIN classes ON professeurs.id_classe = classes.id
");
$profsDetails = $reqProfsDetails->fetchAll();

// 1 de la partie 3
// commenté apres execution car on a besoin de l'ajouter qu'une fois
// $pdo->exec("INSERT INTO matiere (lib) VALUES ('Philosophie')");

// 4 de la partie 3
$reqClassesForm = $pdo->query("SELECT * FROM classes");
$classesForm = $reqClassesForm->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP9 - Manipulation requêtes SQL</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; padding: 0 20px; }
        h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        h2 { color: #2980b9; margin-top: 30px; }
        h3 { color: #7f8c8d; }
        ul { list-style-type: disc; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #3498db; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        form { background: #ecf0f1; padding: 15px; border-radius: 5px; margin: 10px 0; }
        label { display: block; margin: 5px 0; font-weight: bold; }
        input[type="text"], select { padding: 8px; width: 250px; margin-bottom: 10px; border: 1px solid #bdc3c7; border-radius: 3px; }
        button, input[type="submit"] { background-color: #3498db; color: white; padding: 8px 20px; border: none; border-radius: 3px; cursor: pointer; }
        button:hover, input[type="submit"]:hover { background-color: #2980b9; }
        a { color: #3498db; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .action-link { margin-right: 10px; }
        .modifier { color: #e67e22; }
        .supprimer { color: #e74c3c; }
        .success { color: green; font-weight: bold; }
    </style>
</head>
<body>

<h1>TP9 - Manipulation requêtes SQL</h1>

<h2>Liste des étudiants</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Prénom</th>
        <th>Nom</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($etudiants as $etudiant): ?>
    <tr>
        <td><?= htmlspecialchars($etudiant['id']) ?></td>
        <td><?= htmlspecialchars($etudiant['prenom']) ?></td>
        <td><?= htmlspecialchars($etudiant['nom']) ?></td>
        <td>
            <!-- 2 de la partie 4 -->
            <a class="action-link modifier" href="Views/modif_etudiant.php?id=<?= $etudiant['id'] ?>">Modifier</a>
            <!-- 2 de la partie 5 -->
            <a class="action-link supprimer" href="Views/suppression_etudiant.php?id=<?= $etudiant['id'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?');">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Liste des classes</h2>
<ul>
    <?php foreach ($classes as $classe): ?>
    <li><?= htmlspecialchars($classe['libelle']) ?></li>
    <?php endforeach; ?>
</ul>

<h2>Liste des professeurs</h2>
<ul>
    <?php foreach ($professeurs as $prof): ?>
    <li><?= htmlspecialchars($prof['prenom']) ?> <?= htmlspecialchars($prof['nom']) ?></li>
    <?php endforeach; ?>
</ul>

<h2>Professeurs avec matière et classe (Bonus)</h2>
<table>
    <tr>
        <th>Prénom</th>
        <th>Nom</th>
        <th>Matière</th>
        <th>Classe</th>
    </tr>
    <?php foreach ($profsDetails as $prof): ?>
    <tr>
        <td><?= htmlspecialchars($prof['prenom']) ?></td>
        <td><?= htmlspecialchars($prof['nom']) ?></td>
        <td><?= htmlspecialchars($prof['matiere']) ?></td>
        <td><?= htmlspecialchars($prof['classe']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Ajouter une nouvelle matière</h2>
<form action="Views/nouvelle_matiere.php" method="POST">
    <label for="libelle">Libellé :</label>
    <input type="text" id="libelle" name="libelle" required placeholder="Nom de la matière">
    <br>
    <input type="submit" value="Valider">
</form>

<h2>Ajouter un nouvel étudiant</h2>
<form action="Views/nouvel_etudiant.php" method="POST">
    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom" required placeholder="Prénom">
    
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" required placeholder="Nom">
    
    <!-- bonus de la partie 3 -->
    <label for="classe_id">Classe :</label>
    <select id="classe_id" name="classe_id">
        <?php foreach ($classesForm as $cl): ?>
        <option value="<?= $cl['id'] ?>"><?= htmlspecialchars($cl['libelle']) ?></option>
        <?php endforeach; ?>
    </select>
    <br>
    <input type="submit" value="Valider">
</form>

</body>
</html>
