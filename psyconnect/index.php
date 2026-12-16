<?php

session_start();

// --- Charger la connexion à la base de données ---
require_once 'config/db.php';

// --- Charger les modèles ---
require_once 'models/PatientModel.php';
require_once 'models/PsyModel.php';
require_once 'models/MessageModel.php';
require_once 'models/DispoModel.php';
require_once 'models/EvaluationModel.php';

// --- Charger les contrôleurs ---
require_once 'controllers/AuthController.php';
require_once 'controllers/PatientController.php';
require_once 'controllers/PsyController.php';
require_once 'controllers/AdminController.php';

// --- Lire l'URL ---
$controller = $_GET['controller'] ?? 'auth';
$action     = $_GET['action']     ?? 'login';

// --- Appeler la bonne page ---
// Switch simple et lisible : on liste toutes les actions possibles

if ($controller === 'patient') {

    $ctrl = new PatientController();
    if ($action === 'home')               $ctrl->home();
    elseif ($action === 'decouvrir')      $ctrl->decouvrir();
    elseif ($action === 'conversations')  $ctrl->conversations();
    else { header('Location: index.php?controller=patient&action=home'); exit; }

} elseif ($controller === 'psy') {

    $ctrl = new PsyController();
    if ($action === 'home')               $ctrl->home();
    elseif ($action === 'conversations')  $ctrl->conversations();
    elseif ($action === 'disponibilites') $ctrl->disponibilites();
    else { header('Location: index.php?controller=psy&action=home'); exit; }

} elseif ($controller === 'admin') {

    $ctrl = new AdminController();
    if ($action === 'home')            $ctrl->home();
    elseif ($action === 'validations') $ctrl->validations();
    elseif ($action === 'evaluations') $ctrl->evaluations();
    else { header('Location: index.php?controller=admin&action=home'); exit; }

} else {
    // Par défaut : page connexion / déconnexion
    $ctrl = new AuthController();
    if ($action === 'logout') $ctrl->logout();
    else                      $ctrl->login();
}
