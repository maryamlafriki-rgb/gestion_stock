<?php
session_start();

$nom_serveur = "localhost";
$nom_base_de_donne = "stockscan";
$utilisateur = "root";
$motpass = 1234;  // ← hna dir mot de passe dyalk dyal MySQL

try {
    $connexion = new PDO(
        "mysql:host=$nom_serveur;dbname=$nom_base_de_donne;charset=utf8mb4",
        $utilisateur,
        $motpass
    );
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $connexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die(json_encode(['error' => 'Erreur de connexion : ' . $e->getMessage()]));
}
