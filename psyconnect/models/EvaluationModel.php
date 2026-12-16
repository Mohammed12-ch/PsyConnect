<?php


class EvaluationModel {

    private $pdo;

    public function __construct() {
        $this->pdo = getDB();
    }

    // Ajouter ou modifier une évaluation
    public function ajouterOuModifier($note, $commentaire, $idPatient, $idPsy) {
        // Étape 1 : est-ce que ce patient a déjà évalué ce psy ?
        $existe = $this->getEvaluation($idPatient, $idPsy);

        if ($existe) {
            // Oui → on met à jour
            $stmt = $this->pdo->prepare(
                "UPDATE evaluation SET note = ?, commentaire = ?, date_eval = NOW()
                 WHERE idPatient = ? AND idPsy = ?"
            );
            $stmt->execute([$note, $commentaire, $idPatient, $idPsy]);
        } else {
            // Non → on insère
            $stmt = $this->pdo->prepare(
                "INSERT INTO evaluation (note, commentaire, idPatient, idPsy) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$note, $commentaire, $idPatient, $idPsy]);
        }
    }

    // Récupérer l'évaluation d'un patient pour un psy précis
    // Retourne l'évaluation, ou false si pas encore évalué
    public function getEvaluation($idPatient, $idPsy) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM evaluation WHERE idPatient = ? AND idPsy = ?"
        );
        $stmt->execute([$idPatient, $idPsy]);
        return $stmt->fetch();
    }

    // Toutes les évaluations d'un psy, avec le pseudo du patient (pour l'admin)
    public function getEvaluationsDuPsy($idPsy) {
        $stmt = $this->pdo->prepare(
            "SELECT e.*, pa.pseudo
             FROM evaluation e
             JOIN patient pa ON pa.idPatient = e.idPatient
             WHERE e.idPsy = ?
             ORDER BY e.date_eval DESC"
        );
        $stmt->execute([$idPsy]);
        return $stmt->fetchAll();
    }

    // Supprimer une évaluation complètement (admin)
    public function supprimer($idEvaluation) {
        $stmt = $this->pdo->prepare("DELETE FROM evaluation WHERE idEvaluation = ?");
        $stmt->execute([$idEvaluation]);
    }

    // Effacer seulement le commentaire, garder la note (admin)
    public function effacerCommentaire($idEvaluation) {
        $stmt = $this->pdo->prepare("UPDATE evaluation SET commentaire = NULL WHERE idEvaluation = ?");
        $stmt->execute([$idEvaluation]);
    }

    // Compter toutes les évaluations (stats admin)
    public function compter() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM evaluation");
        return $stmt->fetchColumn();
    }
}
