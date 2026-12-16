<?php
// config/db.php
// Connexion à la base de données MySQL avec PDO

function getDB() {
    $host   = 'localhost';
    $dbname = 'psyconnect';
    $user   = 'root';
    $pass   = '';  // Vide par défaut sur XAMPP

    // On crée la connexion PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    
    // Si erreur SQL → PHP affiche une exception (utile pour débogage)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Les résultats des requêtes seront des tableaux associatifs (ex: $row['nom'])
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    return $pdo;
}
