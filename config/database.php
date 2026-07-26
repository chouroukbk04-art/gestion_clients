<?php
$host = 'localhost';
$dbname = 'gestion_entreprise';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connexion réussie !"; // À enlever plus tard
} catch(PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>