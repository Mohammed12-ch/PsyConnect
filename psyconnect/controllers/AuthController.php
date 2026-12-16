<?php


class AuthController {

    // Page connexion + inscription
    public function login() {

        // Si l'utilisateur est déjà connecté, on le redirige directement
        if (isset($_SESSION['role'])) {
            if ($_SESSION['role'] === 'patient') {
                header('Location: index.php?controller=patient&action=home'); exit;
            }
            if ($_SESSION['role'] === 'psy') {
                header('Location: index.php?controller=psy&action=home'); exit;
            }
            if ($_SESSION['role'] === 'admin') {
                header('Location: index.php?controller=admin&action=home'); exit;
            }
        }

        // Variables pour afficher les messages dans la vue
        $erreur = '';
        $succes = '';

        // TRAITEMENT : CONNEXION
        if (isset($_POST['connexion'])) {

            $role = $_POST['role'] ?? '';

            //  Connexion Patient 
            if ($role === 'patient') {
                $pseudo     = trim($_POST['pseudo'] ?? '');
                $motDePasse = $_POST['motDePasse'] ?? '';

                if ($pseudo === '' || $motDePasse === '') {
                    $erreur = 'Veuillez remplir tous les champs.';
                } else {
                    $patient = (new PatientModel())->trouverParPseudoMotDePasse($pseudo, $motDePasse);
                    if ($patient) {
                        // Connexion réussie : on remplit la session
                        $_SESSION['role']    = 'patient';
                        $_SESSION['user_id'] = $patient['idPatient'];
                        $_SESSION['nom']     = $patient['pseudo'];
                        header('Location: index.php?controller=patient&action=home');
                        exit;
                    } else {
                        $erreur = 'Pseudo ou mot de passe incorrect.';
                    }
                }

            // Connexion Psychologue
            } elseif ($role === 'psy') {
                $email      = trim($_POST['email'] ?? '');
                $motDePasse = $_POST['motDePasse'] ?? '';

                if ($email === '' || $motDePasse === '') {
                    $erreur = 'Veuillez remplir tous les champs.';
                } else {
                    $psy = (new PsyModel())->trouverParEmailMotDePasse($email, $motDePasse);
                    if ($psy) {
                        $_SESSION['role']    = 'psy';
                        $_SESSION['user_id'] = $psy['idPsy'];
                        $_SESSION['nom']     = $psy['prenom_psy'] . ' ' . $psy['nom_psy'];
                        header('Location: index.php?controller=psy&action=home');
                        exit;
                    } else {
                        $erreur = 'Email ou mot de passe incorrect.';
                    }
                }

            //  Connexion Admin
            
            } elseif ($role === 'admin') {
                $motDePasse = $_POST['motDePasse'] ?? '';

                if ($motDePasse === '') {
                    $erreur = 'Veuillez entrer le mot de passe admin.';
                } else {
                    $pdo  = getDB();
                    $stmt = $pdo->prepare("SELECT * FROM admin WHERE motDePasse = SHA2(?, 256)");
                    $stmt->execute([$motDePasse]);
                    $admin = $stmt->fetch();

                    if ($admin) {
                        $_SESSION['role']    = 'admin';
                        $_SESSION['user_id'] = $admin['idAdmin'];
                        $_SESSION['nom']     = 'Admin';
                        header('Location: index.php?controller=admin&action=home');
                        exit;
                    } else {
                        $erreur = 'Mot de passe admin incorrect.';
                    }
                }

            } else {
                $erreur = 'Veuillez sélectionner un rôle.';
            }
        }

        // TRAITEMENT : INSCRIPTION PATIENT
        if (isset($_POST['inscription_patient'])) {
            $pseudo     = trim($_POST['pseudo'] ?? '');
            $motDePasse = $_POST['motDePasse'] ?? '';
            $confirm    = $_POST['confirm'] ?? '';

            if ($pseudo === '' || $motDePasse === '') {
                $erreur = 'Veuillez remplir tous les champs.';
            } elseif (strlen($pseudo) < 3) {
                $erreur = 'Le pseudo doit avoir au moins 3 caractères.';
            } elseif ($motDePasse !== $confirm) {
                $erreur = 'Les mots de passe ne correspondent pas.';
            } elseif ((new PatientModel())->pseudoExiste($pseudo)) {
                $erreur = 'Ce pseudo est déjà utilisé.';
            } else {
                (new PatientModel())->creer($pseudo, $motDePasse);
                $succes = 'Compte créé ! Vous pouvez maintenant vous connecter.';
            }
        }

        // TRAITEMENT : INSCRIPTION PSYCHOLOGUE
        if (isset($_POST['inscription_psy'])) {
            $nom        = trim($_POST['nom'] ?? '');
            $prenom     = trim($_POST['prenom'] ?? '');
            $email      = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['motDePasse'] ?? '';
            $confirm    = $_POST['confirm'] ?? '';
            $specialite = trim($_POST['specialite'] ?? '');
            $biographie = trim($_POST['biographie'] ?? '');

            if ($nom === '' || $prenom === '' || $email === '' || $motDePasse === '') {
                $erreur = 'Veuillez remplir tous les champs obligatoires.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreur = 'Adresse email invalide.';
            } elseif ($motDePasse !== $confirm) {
                $erreur = 'Les mots de passe ne correspondent pas.';
            } elseif (strlen($motDePasse) < 6) {
                $erreur = 'Le mot de passe doit avoir au moins 6 caractères.';
            } elseif ((new PsyModel())->emailExiste($email)) {
                $erreur = 'Cet email est déjà utilisé.';
            } else {
                (new PsyModel())->creer($nom, $prenom, $email, $motDePasse, $specialite, $biographie);
                $succes = 'Demande envoyée ! Votre compte sera validé par un administrateur.';
            }
        }

        // Afficher la page connexion/inscription
        include 'views/auth/login.php';
    }

    // Déconnexion
    public function logout() {
        session_destroy();
        header('Location: index.php?controller=auth&action=login');
        exit;
    }
}
