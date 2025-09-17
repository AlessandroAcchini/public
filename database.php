<?php

const HOST = "localhost:3310";
const DB_NAME = "db-films";
const USER = "root";
const PASSWORD = "secret";

function creerConnexion(): PDO
{
    try {
        $connexion = new PDO('mysql:host=' . HOST . ';dbname=' . DB_NAME, USER, PASSWORD);
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $connexion;
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
}

?>
