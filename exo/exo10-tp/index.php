<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('Model/pdo.php');

// Récupérer les données
$etudiants = $pdo->query("SELECT etudiants.*, classes.libelle AS classe_nom FROM etudiants LEFT JOIN classes ON etudiants.classe_id = classes.id")->fetchAll();
$classes = $pdo->query("SELECT * FROM classes")->fetchAll();
$professeurs = $pdo->query("
    SELECT professeurs.*, matiere.lib AS matiere_nom, classes.libelle AS classe_nom
    FROM professeurs
    INNER JOIN matiere ON professeurs.id_matiere = matiere.id
    INNER JOIN classes ON professeurs.id_classe = classes.id
")->fetchAll();
$matieres = $pdo->query("SELECT * FROM matiere")->fetchAll();

$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP10 - Junia</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

<!-- Navbar -->
<nav class="bg-white border-b border-gray-200 px-4 py-3">
    <div class="max-w-screen-xl mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold text-blue-700">Junia - TP10</h1>
        <div class="flex items-center gap-4">
            <?php if ($isLoggedIn): ?>
                <span class="text-sm text-gray-600">Connecté : <?= htmlspecialchars($_SESSION['user_email']) ?></span>
                <a href="Views/admin.php" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2">Admin</a>
                <a href="Views/logout.php" class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-sm px-4 py-2">Déconnexion</a>
            <?php else: ?>
                <a href="Views/login.php" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2">Se connecter</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="max-w-screen-xl mx-auto p-6">

    <!-- Message flash -->
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert">
            <?= htmlspecialchars($_SESSION['flash']) ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <!-- Tableau des étudiants -->
    <h2 class="text-2xl font-bold text-gray-900 mb-4 mt-6">Étudiants</h2>
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mb-10">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">ID</th>
                    <th scope="col" class="px-6 py-3">Prénom</th>
                    <th scope="col" class="px-6 py-3">Nom</th>
                    <th scope="col" class="px-6 py-3">Classe</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($etudiants as $e): ?>
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4"><?= $e['id'] ?></td>
                    <td class="px-6 py-4 font-medium text-gray-900"><?= htmlspecialchars($e['prenom']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($e['nom']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($e['classe_nom'] ?? 'N/A') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Tableau des classes -->
    <h2 class="text-2xl font-bold text-gray-900 mb-4">Classes</h2>
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mb-10">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">ID</th>
                    <th scope="col" class="px-6 py-3">Libellé</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($classes as $c): ?>
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4"><?= $c['id'] ?></td>
                    <td class="px-6 py-4 font-medium text-gray-900"><?= htmlspecialchars($c['libelle']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Tableau des professeurs -->
    <h2 class="text-2xl font-bold text-gray-900 mb-4">Professeurs</h2>
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mb-10">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">ID</th>
                    <th scope="col" class="px-6 py-3">Prénom</th>
                    <th scope="col" class="px-6 py-3">Nom</th>
                    <th scope="col" class="px-6 py-3">Matière</th>
                    <th scope="col" class="px-6 py-3">Classe</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($professeurs as $p): ?>
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4"><?= $p['id'] ?></td>
                    <td class="px-6 py-4 font-medium text-gray-900"><?= htmlspecialchars($p['prenom']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($p['nom']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($p['matiere_nom']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($p['classe_nom']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Tableau des matières -->
    <h2 class="text-2xl font-bold text-gray-900 mb-4">Matières</h2>
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mb-10">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">ID</th>
                    <th scope="col" class="px-6 py-3">Libellé</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($matieres as $m): ?>
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4"><?= $m['id'] ?></td>
                    <td class="px-6 py-4 font-medium text-gray-900"><?= htmlspecialchars($m['lib']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</body>
</html>
