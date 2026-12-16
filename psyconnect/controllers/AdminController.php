<?php


class AdminController {

    // Vérification de sécurité
    private function verifierAdmin() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
    }

    // Tableau de bord avec statistiques
    public function home() {
        $this->verifierAdmin();

        $nbEnAttente = (new PsyModel())->compterEnAttente();
        $nbValides   = (new PsyModel())->compterValides();
        $nbPatients  = (new PatientModel())->compter();
        $nbEvals     = (new EvaluationModel())->compter();

        include 'views/admin/home.php';
    }

    // Gérer les psychologues : valider, refuser, bloquer
    public function validations() {
        $this->verifierAdmin();

        $succes = '';

        // --- Changer le statut d'un psy ---
        if (isset($_POST['changer_statut'])) {
            $idPsy  = (int)($_POST['idPsy']  ?? 0);
            $statut = $_POST['statut'] ?? '';

            // Liste blanche des statuts autorisés
            $statutsValides = ['valide', 'refuse', 'bloque', 'en_attente'];

            if ($idPsy > 0 && in_array($statut, $statutsValides)) {
                (new PsyModel())->changerStatut($idPsy, $statut);
                $succes = 'Statut mis à jour.';
            }
        }

        $psyEnAttente = (new PsyModel())->getPsyEnAttente();
        $psyValides   = (new PsyModel())->getPsyValides();
        $psyBloques   = (new PsyModel())->getPsyBloques();

        include 'views/admin/validations.php';
    }

    // Modérer les évaluations
    public function evaluations() {
        $this->verifierAdmin();

        $succes = '';

        // Supprimer une évaluation 
        if (isset($_POST['supprimer_eval'])) {
            $idEval = (int)($_POST['idEvaluation'] ?? 0);
            $idPsy  = (int)($_POST['idPsy'] ?? 0);

            if ($idEval > 0) {
                (new EvaluationModel())->supprimer($idEval);
                // Recalculer la note moyenne du psy après suppression
                if ($idPsy > 0) {
                    (new PsyModel())->recalculerNote($idPsy);
                }
                $succes = 'Évaluation supprimée.';
            }
        }

        //  Effacer seulement le commentaire 
        if (isset($_POST['effacer_commentaire'])) {
            $idEval = (int)($_POST['idEvaluation'] ?? 0);
            if ($idEval > 0) {
                (new EvaluationModel())->effacerCommentaire($idEval);
                $succes = 'Commentaire effacé.';
            }
        }

        // --- Préparer les données pour la vue ---
        $psys      = (new PsyModel())->getPsyValides();
        $evalModel = new EvaluationModel();

        $evaluationsPsy = [];
        foreach ($psys as $psy) {
            $evals = $evalModel->getEvaluationsDuPsy($psy['idPsy']);
            if (count($evals) > 0) {
                $evaluationsPsy[] = [
                    'psy'   => $psy,
                    'evals' => $evals
                ];
            }
        }

        include 'views/admin/evaluations.php';
    }
}
