<?php

require_once "database.php";
require_once "db-films.php";

// Création de la connexion à la base de données
$host = 'localhost:3310';
$dbname = 'db-films';
$user = 'root';
$pass = 'secret';

try {
    $connexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Appel de la fonction pour récupérer tous les films
    $listefilms = getAllFilms($connexion);

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>

<header>
    <div class="navbar bg-base-100 shadow-sm">
    <a class="btn btn-ghost text-xl">Films</a>
    </div>
</header>

<body class="bg-black">
<div class="grid grid-cols-3 gap-4 justify-center justify-items-center mt-5">
    <?php foreach ($listefilms as $film): ?>
    <div class="card w-96 bg-base-100 card-sm shadow-sm">
      <div class="card-body">
        <h2 class="card-title"><?= htmlspecialchars($film['titre']) ?></h2>
        <h2 class="card-title"><?= htmlspecialchars($film['annee'])?></h2>
        <h2 class="card-title"><?= htmlspecialchars($film['genre'])?></h2>
        <a href="details.php?id=<?= urlencode($film['id']) ?>" class="btn btn-primary">Voir les détails</a>
      </div>
    </div>
    <?php endforeach; ?>
</div>
</body>
</html>