<?php


class PatientController {

    // Vérification de sécurité : appelée en début de chaque méthode
    private function verifierPatient() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
    }

    // Page d'accueil
    public function home() {
        $this->verifierPatient();
        include 'views/patient/home.php';
    }

    // Page "Découvrir les psychologues"
    public function decouvrir() {
        $this->verifierPatient();

        $idPatient = $_SESSION['user_id'];
        $erreur    = '';
        $succes    = '';

        // --- Contacter un psy (premier message) ---
        if (isset($_POST['contacter'])) {
            $idPsy   = (int)($_POST['idPsy'] ?? 0);
            $contenu = trim($_POST['contenu'] ?? '');

            if ($contenu === '') {
                $erreur = 'Le message ne peut pas être vide.';
            } elseif ($idPsy <= 0) {
                $erreur = 'Psychologue invalide.';
            } else {
                (new MessageModel())->envoyer($contenu, $idPatient, $idPsy, 'patient');
                $succes = 'Message envoyé !';
            }
        }

        // --- Évaluer un psy ---
        if (isset($_POST['evaluer'])) {
            $idPsy       = (int)($_POST['idPsy'] ?? 0);
            $note        = (int)($_POST['note'] ?? 0);
            $commentaire = trim($_POST['commentaire'] ?? '');

            if ($note < 1 || $note > 5) {
                $erreur = 'La note doit être entre 1 et 5.';
            } elseif ($idPsy <= 0) {
                $erreur = 'Psychologue invalide.';
            } else {
                (new EvaluationModel())->ajouterOuModifier($note, $commentaire, $idPatient, $idPsy);
                (new PsyModel())->recalculerNote($idPsy);
                $succes = 'Évaluation enregistrée !';
            }
        }

        // Préparer les données pour la vue 

        // Liste des psy validés
        $psys = (new PsyModel())->getPsyValides();

        // Disponibilités de chaque psy
       
        $dispoModel = new DispoModel();
        $disposPsy  = [];
        foreach ($psys as $psy) {
            $disposPsy[$psy['idPsy']] = $dispoModel->getDisposDuPsy($psy['idPsy']);
        }

        // IDs des psy déjà contactés par ce patient
        $psyContactes  = [];
        $listeContactes = (new MessageModel())->getPsyContactesParPatient($idPatient);
        foreach ($listeContactes as $c) {
            $psyContactes[] = $c['idPsy'];
        }

        // Évaluations déjà faites par ce patient
        $evalModel = new EvaluationModel();
        $mesEvals  = [];
        foreach ($psys as $psy) {
            $eval = $evalModel->getEvaluation($idPatient, $psy['idPsy']);
            if ($eval) {
                $mesEvals[$psy['idPsy']] = $eval;
            }
        }

        include 'views/patient/decouvrir.php';
    }

    // Page conversations du patient
    public function conversations() {
        $this->verifierPatient();

        $idPatient = $_SESSION['user_id'];

        // --- Envoyer un message ---
        if (isset($_POST['envoyer'])) {
            $idPsy   = (int)($_POST['idPsy'] ?? 0);
            $contenu = trim($_POST['contenu'] ?? '');

            if ($contenu !== '' && $idPsy > 0) {
                (new MessageModel())->envoyer($contenu, $idPatient, $idPsy, 'patient');
            }
            // Redirection après POST pour éviter le double envoi si l'utilisateur recharge la page
            header("Location: index.php?controller=patient&action=conversations&idPsy=$idPsy");
            exit;
        }

        // --- Préparer les données pour la vue ---

        // Liste des psy contactés (sidebar)
        $psyContactes = (new MessageModel())->getPsyContactesParPatient($idPatient);

        // Quel psy est sélectionné ?
        $idPsySelectionne = (int)($_GET['idPsy'] ?? 0);

        // Si aucun sélectionné, ouvrir la première conversation automatiquement
        if ($idPsySelectionne === 0 && count($psyContactes) > 0) {
            $idPsySelectionne = $psyContactes[0]['idPsy'];
        }

        // Messages et infos du psy sélectionné
        $messages       = [];
        $psySelectionne = null;
        if ($idPsySelectionne > 0) {
            $messages       = (new MessageModel())->getConversation($idPatient, $idPsySelectionne);
            $psySelectionne = (new PsyModel())->getPsyParId($idPsySelectionne);
        }

        include 'views/patient/conversations.php';
    }
}
