<?php


class PsyController {

    // Vérification de sécurité
    private function verifierPsy() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'psy') {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
    }

    // Page d'accueil
    public function home() {
        $this->verifierPsy();

        $idPsy = $_SESSION['user_id'];
        $psy   = (new PsyModel())->getPsyParId($idPsy);

        include 'views/psy/home.php';
    }

    // Page conversations du psy
    public function conversations() {
        $this->verifierPsy();

        $idPsy = $_SESSION['user_id'];

        // Un psy non validé ne peut pas voir les conversations
        $psy = (new PsyModel())->getPsyParId($idPsy);
        if ($psy['statut'] !== 'valide') {
            header('Location: index.php?controller=psy&action=home');
            exit;
        }

        //  Envoyer un message 
        if (isset($_POST['envoyer'])) {
            $idPatient = (int)($_POST['idPatient'] ?? 0);
            $contenu   = trim($_POST['contenu'] ?? '');

            if ($contenu !== '' && $idPatient > 0) {
                (new MessageModel())->envoyer($contenu, $idPatient, $idPsy, 'psychologue');
            }
            header("Location: index.php?controller=psy&action=conversations&idPatient=$idPatient");
            exit;
        }

        //  Préparer les données pour la vue 

        // Liste des patients (sidebar)
        $patientsContactes = (new MessageModel())->getPatientsContactesParPsy($idPsy);

        // Quel patient est sélectionné ?
        $idPatientSelectionne = (int)($_GET['idPatient'] ?? 0);

        if ($idPatientSelectionne === 0 && count($patientsContactes) > 0) {
            $idPatientSelectionne = $patientsContactes[0]['idPatient'];
        }

        // Messages et infos du patient sélectionné
        $messages           = [];
        $patientSelectionne = null;
        if ($idPatientSelectionne > 0) {
            $messages = (new MessageModel())->getConversation($idPatientSelectionne, $idPsy);
            // On cherche le patient dans la liste déjà récupérée (pas de requête SQL en plus)
            foreach ($patientsContactes as $p) {
                if ($p['idPatient'] == $idPatientSelectionne) {
                    $patientSelectionne = $p;
                    break;
                }
            }
        }

        include 'views/psy/conversations.php';
    }

    // Page gestion des disponibilités
    public function disponibilites() {
        $this->verifierPsy();

        $idPsy = $_SESSION['user_id'];

        // Un psy non validé ne peut pas gérer ses dispos
        $psy = (new PsyModel())->getPsyParId($idPsy);
        if ($psy['statut'] !== 'valide') {
            header('Location: index.php?controller=psy&action=home');
            exit;
        }

        $erreur = '';
        $succes = '';

        //  Ajouter un créneau 
        if (isset($_POST['ajouter'])) {
            $jour       = $_POST['jour']        ?? '';
            $heureDebut = $_POST['heure_debut'] ?? '';
            $heureFin   = $_POST['heure_fin']   ?? '';

            if ($jour === '' || $heureDebut === '' || $heureFin === '') {
                $erreur = 'Veuillez remplir tous les champs.';
            } elseif ($heureDebut >= $heureFin) {
                $erreur = "L'heure de début doit être avant l'heure de fin.";
            } else {
                (new DispoModel())->ajouter($idPsy, $jour, $heureDebut, $heureFin);
                $succes = 'Créneau ajouté !';
            }
        }

        //  Supprimer un créneau 
        if (isset($_POST['supprimer'])) {
            $idDispo = (int)($_POST['idDispo'] ?? 0);
            if ($idDispo > 0) {
                (new DispoModel())->supprimer($idDispo, $idPsy);
                $succes = 'Créneau supprimé !';
            }
        }

        // Tous les créneaux du psy
        $dispos = (new DispoModel())->getDisposDuPsy($idPsy);

        include 'views/psy/disponibilites.php';
    }
}
