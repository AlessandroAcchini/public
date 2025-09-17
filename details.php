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
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupérer l'ID du film depuis l'URL
if (!isset($_GET['id']) || !is_numeric($_GET['id']) || $_GET['id'] <= 0) {
    die("ID du film invalide.");
}

$id = (int)$_GET['id'];

// Récupérer les détails du film
$film = getFilmDetails($connexion, $id);

if (!$film) {
    die("Film non trouvé.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Détails du film</title>
</head>
<body>

<div class="card bg-base-100 image-full w-96 shadow-sm">
  <figure>
    <img
      src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp"
      alt="Shoes" />
  </figure>
  <div class="card-body">
    <h1><?= htmlspecialchars($film['titre']) ?></h1>
    <p><strong>Année :</strong> <?= htmlspecialchars($film['annee']) ?></p>
    <p><strong>Genre :</strong> <?= htmlspecialchars($film['genre']) ?></p>
    <p><strong>Résumé :</strong> <?= htmlspecialchars($film['synopsis']) ?></p>
    <a href="index.php" class="btn btn-primary">Retour à la liste</a>
    </div>
  </div>
</div>

    
    
</body>
</html>

