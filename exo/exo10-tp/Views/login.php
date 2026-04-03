<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('../Model/pdo.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $req = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $req->execute(['email' => $email]);
        $user = $req->fetch();

        if ($user && password_verify($password, $user['password'])) { // on utilise password_verify pour pouvoir check si un password est correct malgré le fait qu'il est stocké hashé dans la base de donnée
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            header('Location: admin.php');
            exit;
        } else {
            $error = 'Email ou mot de passe incorrect.';
        }
    } else {
        $error = 'Veuillez remplir tous les champs.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Junia</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

<div class="flex min-h-screen items-center justify-center px-4">
    <div class="w-full max-w-sm bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Connexion</h2>

        <?php if ($error): ?>
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50" role="alert">
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <div>
            <form action="login.php" method="POST">
                <div class="mb-5">
                    <label for="email" class="block mb-2 text-sm font-medium text-gray-900">Email</label>
                    <input type="email" id="email" name="email" required
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                           placeholder="admin@junia.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="mb-5">
                    <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Mot de passe</label>
                    <input type="password" id="password" name="password" required
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                           placeholder="••••••••">
                </div>
                <button type="submit"
                        class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                    Se connecter
                </button>
            </form>
        </div>

        <p class="mt-4 text-sm text-gray-500 text-center">
            <a href="../index.php" class="text-blue-700 hover:underline">← Retour à l'accueil</a>
        </p>

        <div class="mt-4 p-3 bg-yellow-50 rounded-lg text-xs text-yellow-800">
            <strong>Compte par défaut :</strong><br>
            Email : admin@junia.com<br>
            Mot de passe : password
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</body>
</html>
