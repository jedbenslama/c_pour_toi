<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require('../Model/pdo.php');

$message = '';
$messageType = 'green';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    try {
        // étudiants
        if ($action === 'add_etudiant') {
            $req = $pdo->prepare("INSERT INTO etudiants (prenom, nom, classe_id) VALUES (:prenom, :nom, :classe_id)");
            $req->execute([
                'prenom' => trim($_POST['prenom']),
                'nom' => trim($_POST['nom']),
                'classe_id' => intval($_POST['classe_id'])
            ]);
            $message = 'Étudiant ajouté avec succès.';
        }
        elseif ($action === 'edit_etudiant') {
            $req = $pdo->prepare("UPDATE etudiants SET prenom = :prenom, nom = :nom, classe_id = :classe_id WHERE id = :id");
            $req->execute([
                'prenom' => trim($_POST['prenom']),
                'nom' => trim($_POST['nom']),
                'classe_id' => intval($_POST['classe_id']),
                'id' => intval($_POST['id'])
            ]);
            $message = 'Étudiant modifié avec succès.';
        }
        elseif ($action === 'delete_etudiant') {
            $req = $pdo->prepare("DELETE FROM etudiants WHERE id = :id");
            $req->execute(['id' => intval($_POST['id'])]);
            $message = 'Étudiant supprimé avec succès.';
        }

        // classes
        elseif ($action === 'add_classe') {
            $req = $pdo->prepare("INSERT INTO classes (libelle) VALUES (:libelle)");
            $req->execute(['libelle' => trim($_POST['libelle'])]);
            $message = 'Classe ajoutée avec succès.';
        }
        elseif ($action === 'edit_classe') {
            $req = $pdo->prepare("UPDATE classes SET libelle = :libelle WHERE id = :id");
            $req->execute(['libelle' => trim($_POST['libelle']), 'id' => intval($_POST['id'])]);
            $message = 'Classe modifiée avec succès.';
        }
        elseif ($action === 'delete_classe') {
            $req = $pdo->prepare("DELETE FROM classes WHERE id = :id");
            $req->execute(['id' => intval($_POST['id'])]);
            $message = 'Classe supprimée avec succès.';
        }

        // matieres
        elseif ($action === 'add_matiere') {
            $req = $pdo->prepare("INSERT INTO matiere (lib) VALUES (:lib)");
            $req->execute(['lib' => trim($_POST['lib'])]);
            $message = 'Matière ajoutée avec succès.';
        }
        elseif ($action === 'edit_matiere') {
            $req = $pdo->prepare("UPDATE matiere SET lib = :lib WHERE id = :id");
            $req->execute(['lib' => trim($_POST['lib']), 'id' => intval($_POST['id'])]);
            $message = 'Matière modifiée avec succès.';
        }
        elseif ($action === 'delete_matiere') {
            $req = $pdo->prepare("DELETE FROM matiere WHERE id = :id");
            $req->execute(['id' => intval($_POST['id'])]);
            $message = 'Matière supprimée avec succès.';
        }

        // professeurs
        elseif ($action === 'add_professeur') {
            $req = $pdo->prepare("INSERT INTO professeurs (prenom, nom, id_matiere, id_classe) VALUES (:prenom, :nom, :id_matiere, :id_classe)");
            $req->execute([
                'prenom' => trim($_POST['prenom']),
                'nom' => trim($_POST['nom']),
                'id_matiere' => intval($_POST['id_matiere']),
                'id_classe' => intval($_POST['id_classe'])
            ]);
            $message = 'Professeur ajouté avec succès.';
        }
        elseif ($action === 'edit_professeur') {
            $req = $pdo->prepare("UPDATE professeurs SET prenom = :prenom, nom = :nom, id_matiere = :id_matiere, id_classe = :id_classe WHERE id = :id");
            $req->execute([
                'prenom' => trim($_POST['prenom']),
                'nom' => trim($_POST['nom']),
                'id_matiere' => intval($_POST['id_matiere']),
                'id_classe' => intval($_POST['id_classe']),
                'id' => intval($_POST['id'])
            ]);
            $message = 'Professeur modifié avec succès.';
        }
        elseif ($action === 'delete_professeur') {
            $req = $pdo->prepare("DELETE FROM professeurs WHERE id = :id");
            $req->execute(['id' => intval($_POST['id'])]);
            $message = 'Professeur supprimé avec succès.';
        }

    } catch (PDOException $e) {
        $message = 'Erreur : ' . $e->getMessage();
        $messageType = 'red';
    }
}

$etudiants = $pdo->query("SELECT etudiants.*, classes.libelle AS classe_nom FROM etudiants LEFT JOIN classes ON etudiants.classe_id = classes.id ORDER BY etudiants.id")->fetchAll();
$classes = $pdo->query("SELECT * FROM classes ORDER BY id")->fetchAll();
$matieres = $pdo->query("SELECT * FROM matiere ORDER BY id")->fetchAll();
$professeurs = $pdo->query("
    SELECT professeurs.*, matiere.lib AS matiere_nom, classes.libelle AS classe_nom
    FROM professeurs
    INNER JOIN matiere ON professeurs.id_matiere = matiere.id
    INNER JOIN classes ON professeurs.id_classe = classes.id
    ORDER BY professeurs.id
")->fetchAll();

$tab = $_GET['tab'] ?? 'etudiants';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Junia</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

<!-- Navbar -->
<nav class="bg-white border-b border-gray-200 px-4 py-3">
    <div class="max-w-screen-xl mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold text-blue-700">Junia - Administration</h1>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-600"><?= htmlspecialchars($_SESSION['user_email']) ?></span>
            <a href="../index.php" class="text-gray-700 hover:text-blue-700 font-medium text-sm">Accueil</a>
            <a href="logout.php" class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-sm px-4 py-2">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="max-w-screen-xl mx-auto p-6">

    <!-- Message flash -->
    <?php if ($message): ?>
    <div class="p-4 mb-4 text-sm text-<?= $messageType ?>-800 rounded-lg bg-<?= $messageType ?>-50" role="alert">
        <?= htmlspecialchars($message) ?>
    </div>
    <?php endif; ?>

    <!-- Onglets -->
    <div class="mb-6 border-b border-gray-200">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500">
            <li class="me-2">
                <a href="admin.php?tab=etudiants" class="inline-flex items-center justify-center p-4 border-b-2 rounded-t-lg <?= $tab === 'etudiants' ? 'text-blue-600 border-blue-600' : 'border-transparent hover:text-gray-600 hover:border-gray-300' ?>">
                    Étudiants
                </a>
            </li>
            <li class="me-2">
                <a href="admin.php?tab=classes" class="inline-flex items-center justify-center p-4 border-b-2 rounded-t-lg <?= $tab === 'classes' ? 'text-blue-600 border-blue-600' : 'border-transparent hover:text-gray-600 hover:border-gray-300' ?>">
                    Classes
                </a>
            </li>
            <li class="me-2">
                <a href="admin.php?tab=matieres" class="inline-flex items-center justify-center p-4 border-b-2 rounded-t-lg <?= $tab === 'matieres' ? 'text-blue-600 border-blue-600' : 'border-transparent hover:text-gray-600 hover:border-gray-300' ?>">
                    Matières
                </a>
            </li>
            <li class="me-2">
                <a href="admin.php?tab=professeurs" class="inline-flex items-center justify-center p-4 border-b-2 rounded-t-lg <?= $tab === 'professeurs' ? 'text-blue-600 border-blue-600' : 'border-transparent hover:text-gray-600 hover:border-gray-300' ?>">
                    Professeurs
                </a>
            </li>
        </ul>
    </div>

    <?php if ($tab === 'etudiants'): ?>

    <h2 class="text-2xl font-bold text-gray-900 mb-4">Gestion des étudiants</h2>

    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h3 class="text-lg font-semibold mb-4">Ajouter un étudiant</h3>
        <form action="admin.php?tab=etudiants" method="POST" class="flex flex-wrap gap-4 items-end">
            <input type="hidden" name="action" value="add_etudiant">
            <div>
                <label for="add_prenom" class="block mb-2 text-sm font-medium text-gray-900">Prénom</label>
                <input type="text" id="add_prenom" name="prenom" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Prénom">
            </div>
            <div>
                <label for="add_nom" class="block mb-2 text-sm font-medium text-gray-900">Nom</label>
                <input type="text" id="add_nom" name="nom" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Nom">
            </div>
            <div>
                <label for="add_classe" class="block mb-2 text-sm font-medium text-gray-900">Classe</label>
                <select id="add_classe" name="classe_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                    <?php foreach ($classes as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">Ajouter</button>
        </form>
    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Prénom</th>
                    <th class="px-6 py-3">Nom</th>
                    <th class="px-6 py-3">Classe</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($etudiants as $e): ?>
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4"><?= $e['id'] ?></td>
                    <td class="px-6 py-4">
                        <form action="admin.php?tab=etudiants" method="POST" class="flex items-center gap-2" id="form_edit_e_<?= $e['id'] ?>">
                            <input type="hidden" name="action" value="edit_etudiant">
                            <input type="hidden" name="id" value="<?= $e['id'] ?>">
                            <input type="text" name="prenom" value="<?= htmlspecialchars($e['prenom']) ?>" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-1.5 w-28">
                    </td>
                    <td class="px-6 py-4">
                            <input type="text" name="nom" value="<?= htmlspecialchars($e['nom']) ?>" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-1.5 w-28">
                    </td>
                    <td class="px-6 py-4">
                            <select name="classe_id" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-1.5">
                                <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= $c['id'] == $e['classe_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['libelle']) ?></option>
                                <?php endforeach; ?>
                            </select>
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                            <button type="submit" class="text-white bg-yellow-500 hover:bg-yellow-600 font-medium rounded-lg text-xs px-3 py-1.5">Modifier</button>
                        </form>
                        <form action="admin.php?tab=etudiants" method="POST" onsubmit="return confirm('Supprimer cet étudiant ?');">
                            <input type="hidden" name="action" value="delete_etudiant">
                            <input type="hidden" name="id" value="<?= $e['id'] ?>">
                            <button type="submit" class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-xs px-3 py-1.5">Supprimer</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php elseif ($tab === 'classes'): ?>

    <h2 class="text-2xl font-bold text-gray-900 mb-4">Gestion des classes</h2>

    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h3 class="text-lg font-semibold mb-4">Ajouter une classe</h3>
        <form action="admin.php?tab=classes" method="POST" class="flex gap-4 items-end">
            <input type="hidden" name="action" value="add_classe">
            <div>
                <label for="add_libelle_c" class="block mb-2 text-sm font-medium text-gray-900">Libellé</label>
                <input type="text" id="add_libelle_c" name="libelle" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Nom de la classe">
            </div>
            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">Ajouter</button>
        </form>
    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Libellé</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($classes as $c): ?>
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4"><?= $c['id'] ?></td>
                    <td class="px-6 py-4">
                        <form action="admin.php?tab=classes" method="POST" class="flex items-center gap-2">
                            <input type="hidden" name="action" value="edit_classe">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <input type="text" name="libelle" value="<?= htmlspecialchars($c['libelle']) ?>" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-1.5 w-48">
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                            <button type="submit" class="text-white bg-yellow-500 hover:bg-yellow-600 font-medium rounded-lg text-xs px-3 py-1.5">Modifier</button>
                        </form>
                        <form action="admin.php?tab=classes" method="POST" onsubmit="return confirm('Supprimer cette classe ? Attention : les étudiants et professeurs liés seront aussi supprimés.');">
                            <input type="hidden" name="action" value="delete_classe">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button type="submit" class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-xs px-3 py-1.5">Supprimer</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php elseif ($tab === 'matieres'): ?>

    <h2 class="text-2xl font-bold text-gray-900 mb-4">Gestion des matières</h2>

    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h3 class="text-lg font-semibold mb-4">Ajouter une matière</h3>
        <form action="admin.php?tab=matieres" method="POST" class="flex gap-4 items-end">
            <input type="hidden" name="action" value="add_matiere">
            <div>
                <label for="add_lib" class="block mb-2 text-sm font-medium text-gray-900">Libellé</label>
                <input type="text" id="add_lib" name="lib" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Nom de la matière">
            </div>
            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">Ajouter</button>
        </form>
    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Libellé</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($matieres as $m): ?>
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4"><?= $m['id'] ?></td>
                    <td class="px-6 py-4">
                        <form action="admin.php?tab=matieres" method="POST" class="flex items-center gap-2">
                            <input type="hidden" name="action" value="edit_matiere">
                            <input type="hidden" name="id" value="<?= $m['id'] ?>">
                            <input type="text" name="lib" value="<?= htmlspecialchars($m['lib']) ?>" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-1.5 w-48">
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                            <button type="submit" class="text-white bg-yellow-500 hover:bg-yellow-600 font-medium rounded-lg text-xs px-3 py-1.5">Modifier</button>
                        </form>
                        <form action="admin.php?tab=matieres" method="POST" onsubmit="return confirm('Supprimer cette matière ?');">
                            <input type="hidden" name="action" value="delete_matiere">
                            <input type="hidden" name="id" value="<?= $m['id'] ?>">
                            <button type="submit" class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-xs px-3 py-1.5">Supprimer</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php elseif ($tab === 'professeurs'): ?>

    <h2 class="text-2xl font-bold text-gray-900 mb-4">Gestion des professeurs</h2>

    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h3 class="text-lg font-semibold mb-4">Ajouter un professeur</h3>
        <form action="admin.php?tab=professeurs" method="POST" class="flex flex-wrap gap-4 items-end">
            <input type="hidden" name="action" value="add_professeur">
            <div>
                <label for="add_prenom_p" class="block mb-2 text-sm font-medium text-gray-900">Prénom</label>
                <input type="text" id="add_prenom_p" name="prenom" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Prénom">
            </div>
            <div>
                <label for="add_nom_p" class="block mb-2 text-sm font-medium text-gray-900">Nom</label>
                <input type="text" id="add_nom_p" name="nom" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Nom">
            </div>
            <div>
                <label for="add_matiere_p" class="block mb-2 text-sm font-medium text-gray-900">Matière</label>
                <select id="add_matiere_p" name="id_matiere" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                    <?php foreach ($matieres as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['lib']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="add_classe_p" class="block mb-2 text-sm font-medium text-gray-900">Classe</label>
                <select id="add_classe_p" name="id_classe" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                    <?php foreach ($classes as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">Ajouter</button>
        </form>
    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Prénom</th>
                    <th class="px-6 py-3">Nom</th>
                    <th class="px-6 py-3">Matière</th>
                    <th class="px-6 py-3">Classe</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($professeurs as $p): ?>
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4"><?= $p['id'] ?></td>
                    <td class="px-6 py-4">
                        <form action="admin.php?tab=professeurs" method="POST" class="flex items-center gap-2">
                            <input type="hidden" name="action" value="edit_professeur">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <input type="text" name="prenom" value="<?= htmlspecialchars($p['prenom']) ?>" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-1.5 w-28">
                    </td>
                    <td class="px-6 py-4">
                            <input type="text" name="nom" value="<?= htmlspecialchars($p['nom']) ?>" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-1.5 w-28">
                    </td>
                    <td class="px-6 py-4">
                            <select name="id_matiere" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-1.5">
                                <?php foreach ($matieres as $m): ?>
                                <option value="<?= $m['id'] ?>" <?= $m['id'] == $p['id_matiere'] ? 'selected' : '' ?>><?= htmlspecialchars($m['lib']) ?></option>
                                <?php endforeach; ?>
                            </select>
                    </td>
                    <td class="px-6 py-4">
                            <select name="id_classe" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-1.5">
                                <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= $c['id'] == $p['id_classe'] ? 'selected' : '' ?>><?= htmlspecialchars($c['libelle']) ?></option>
                                <?php endforeach; ?>
                            </select>
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                            <button type="submit" class="text-white bg-yellow-500 hover:bg-yellow-600 font-medium rounded-lg text-xs px-3 py-1.5">Modifier</button>
                        </form>
                        <form action="admin.php?tab=professeurs" method="POST" onsubmit="return confirm('Supprimer ce professeur ?');">
                            <input type="hidden" name="action" value="delete_professeur">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button type="submit" class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-xs px-3 py-1.5">Supprimer</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php endif; ?>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</body>
</html>
