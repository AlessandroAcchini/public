<?php

require_once "database.php";

function getAllFilms(PDO $connexion): array{
    $requete = "SELECT films.*, genres.nom AS genre FROM films, genres WHERE films.genre_id = genres.id";
    $requetePDO = $connexion->prepare($requete);
    $requetePDO->execute();
    $listeFilms = $requetePDO->fetchAll(PDO::FETCH_ASSOC);
    return $listeFilms;
}

function getFilmDetails(PDO $connexion, int $filmId): ?array {
    $requete = "SELECT films.*, genres.nom AS genre FROM films JOIN genres ON films.genre_id = genres.id WHERE films.id = :filmId";
    $requetePDO = $connexion->prepare($requete);
    $requetePDO->bindParam(':filmId', $filmId, PDO::PARAM_INT);
    $requetePDO->execute();
    $filmDetails = $requetePDO->fetch(PDO::FETCH_ASSOC);
    return $filmDetails ?: null;
}

?>