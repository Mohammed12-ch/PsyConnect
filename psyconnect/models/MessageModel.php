<?php

class MessageModel {

    private $pdo;

    public function __construct() {
        $this->pdo = getDB();
    }

    // Envoyer un message 
    public function envoyer($contenu, $idPatient, $idPsy, $envoyePar) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO message (contenu, idPatient, idPsy, envoyePar) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$contenu, $idPatient, $idPsy, $envoyePar]);
        // date_envoi est remplie automatiquement par MySQL (DEFAULT CURRENT_TIMESTAMP)
    }

    // Tous les messages d'une conversation, du plus ancien au plus récent
    public function getConversation($idPatient, $idPsy) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM message
             WHERE idPatient = ? AND idPsy = ?
             ORDER BY date_envoi ASC"
        );
        $stmt->execute([$idPatient, $idPsy]);
        return $stmt->fetchAll();
    }

    // Liste des psy contactés par un patient (pour la sidebar patient)
    public function getPsyContactesParPatient($idPatient) {
        $stmt = $this->pdo->prepare(
            "SELECT DISTINCT p.idPsy, p.nom_psy, p.prenom_psy, p.specialite
             FROM psychologue p
             INNER JOIN message m ON m.idPsy = p.idPsy
             WHERE m.idPatient = ?"
        );
        $stmt->execute([$idPatient]);
        return $stmt->fetchAll();
    }

    // Liste des patients qui ont écrit à un psy (pour la sidebar psy)
    public function getPatientsContactesParPsy($idPsy) {
        $stmt = $this->pdo->prepare(
            "SELECT DISTINCT pa.idPatient, pa.pseudo
             FROM patient pa
             INNER JOIN message m ON m.idPatient = pa.idPatient
             WHERE m.idPsy = ?"
        );
        $stmt->execute([$idPsy]);
        return $stmt->fetchAll();
    }

    // Le dernier message d'une conversation (aperçu dans la sidebar)
    public function getDernierMessage($idPatient, $idPsy) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM message
             WHERE idPatient = ? AND idPsy = ?
             ORDER BY date_envoi DESC
             LIMIT 1"
        );
        $stmt->execute([$idPatient, $idPsy]);
        return $stmt->fetch();
    }
}
