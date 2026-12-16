<?php


class PatientModel {

    private $pdo; // La connexion à la base de données

    public function __construct() {
        $this->pdo = getDB(); // On se connecte dès la création du modèle
    }

    // Chercher un patient par son pseudo et mot de passe (pour la connexion)
    public function trouverParPseudoMotDePasse($pseudo, $motDePasse) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM patient WHERE pseudo = ? AND motDePasse = SHA2(?, 256)"
        );
        $stmt->execute([$pseudo, $motDePasse]);
        return $stmt->fetch(); // Retourne le patient trouvé, ou false si rien
    }

    // Créer un nouveau patient (inscription)
    public function creer($pseudo, $motDePasse) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO patient (pseudo, motDePasse) VALUES (?, SHA2(?, 256))"
        );
        $stmt->execute([$pseudo, $motDePasse]);
    }

    // Vérifier si un pseudo est déjà utilisé
    public function pseudoExiste($pseudo) {
        $stmt = $this->pdo->prepare("SELECT idPatient FROM patient WHERE pseudo = ?");
        $stmt->execute([$pseudo]);
        return $stmt->fetch() !== false; // true = pseudo pris, false = disponible
    }

    // Compter tous les patients (pour les statistiques admin)
    public function compter() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM patient");
        return $stmt->fetchColumn();
    }
}
