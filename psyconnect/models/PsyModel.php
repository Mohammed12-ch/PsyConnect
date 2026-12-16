<?php


class PsyModel {

    private $pdo;

    public function __construct() {
        $this->pdo = getDB();
    }

    // Chercher un psy par email + mot de passe (pour la connexion)
    public function trouverParEmailMotDePasse($email, $motDePasse) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM psychologue WHERE email_psy = ? AND motDePasse = SHA2(?, 256)"
        );
        $stmt->execute([$email, $motDePasse]);
        return $stmt->fetch();
    }

    // Créer un nouveau psy (inscription)
    public function creer($nom, $prenom, $email, $motDePasse, $specialite, $biographie) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO psychologue (nom_psy, prenom_psy, email_psy, motDePasse, specialite, biographie)
             VALUES (?, ?, ?, SHA2(?, 256), ?, ?)"
        );
        $stmt->execute([$nom, $prenom, $email, $motDePasse, $specialite, $biographie]);
    }

    // Vérifier si un email est déjà utilisé
    public function emailExiste($email) {
        $stmt = $this->pdo->prepare("SELECT idPsy FROM psychologue WHERE email_psy = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }

    // Récupérer un seul psy par son ID
    public function getPsyParId($idPsy) {
        $stmt = $this->pdo->prepare("SELECT * FROM psychologue WHERE idPsy = ?");
        $stmt->execute([$idPsy]);
        return $stmt->fetch();
    }

    // Tous les psy validés, triés par note (page Découvrir + admin)
        
    public function getPsyValides() {
        $stmt = $this->pdo->query(
            "SELECT * FROM psychologue WHERE statut = 'valide' ORDER BY noteMoyenne DESC"
        );
        return $stmt->fetchAll();
    }

    // Psy en attente de validation (admin)
    public function getPsyEnAttente() {
        $stmt = $this->pdo->query("SELECT * FROM psychologue WHERE statut = 'en_attente'");
        return $stmt->fetchAll();
    }

    // Psy bloqués (admin)
    public function getPsyBloques() {
        $stmt = $this->pdo->query("SELECT * FROM psychologue WHERE statut = 'bloque'");
        return $stmt->fetchAll();
    }

    // Changer le statut d'un psy : valide / refuse / bloque
    public function changerStatut($idPsy, $statut) {
        $stmt = $this->pdo->prepare("UPDATE psychologue SET statut = ? WHERE idPsy = ?");
        $stmt->execute([$statut, $idPsy]);
    }

    // Recalculer la note moyenne d'un psy après ajout ou suppression d'une évaluation
    public function recalculerNote($idPsy) {
        // Étape 1 : calculer la nouvelle moyenne
        $stmt = $this->pdo->prepare("SELECT COALESCE(AVG(note), 0) FROM evaluation WHERE idPsy = ?");
        $stmt->execute([$idPsy]);
        $moyenne = $stmt->fetchColumn();

        // Étape 2 : mettre à jour le psy avec cette moyenne
        $stmt2 = $this->pdo->prepare("UPDATE psychologue SET noteMoyenne = ? WHERE idPsy = ?");
        $stmt2->execute([$moyenne, $idPsy]);
    }

    // Compter les psy validés (stats admin)
    public function compterValides() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM psychologue WHERE statut = 'valide'");
        return $stmt->fetchColumn();
    }

    // Compter les psy en attente (stats admin)
    public function compterEnAttente() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM psychologue WHERE statut = 'en_attente'");
        return $stmt->fetchColumn();
    }
}
