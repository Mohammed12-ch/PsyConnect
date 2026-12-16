<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PsyConnect — Administration</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<?php include 'views/layout/navbar.php'; ?>
<div class="page-contenu">

  <div class="page-header">
    <div>
      <h1>Tableau de bord</h1>
      <p>Vue d'ensemble de la plateforme PsyConnect</p>
    </div>
  </div>

  <!-- Statistiques avec les 4 couleurs sémantiques -->
  <div class="stats-grille">
    <div class="stat-card stat-attente">
      <div class="stat-chiffre"><?= $nbEnAttente ?></div>
      <div class="stat-label">⏳ En attente de validation</div>
    </div>
    <div class="stat-card stat-valide">
      <div class="stat-chiffre"><?= $nbValides ?></div>
      <div class="stat-label">🌿 Psychologues actifs</div>
    </div>
    <div class="stat-card stat-patient">
      <div class="stat-chiffre"><?= $nbPatients ?></div>
      <div class="stat-label">✦ Patients inscrits</div>
    </div>
    <div class="stat-card stat-eval">
      <div class="stat-chiffre"><?= $nbEvals ?></div>
      <div class="stat-label">★ Évaluations totales</div>
    </div>
  </div>

  <!-- Accès rapide -->
  <div class="hero-cards" style="justify-content:flex-start">
    <a href="index.php?controller=admin&action=validations"
       class="hero-card" style="text-align:left;align-items:flex-start;border-left:4px solid var(--sauge)">
      <div class="hero-card-icon icon-sauge">✅</div>
      <div>
        <h2 style="font-size:1.05rem">
          Gérer les psychologues
          <?php if ($nbEnAttente > 0): ?>
            <span class="badge-alerte"><?= $nbEnAttente ?></span>
          <?php endif; ?>
        </h2>
        <p style="font-size:.84rem">Valider, refuser ou bloquer des comptes.</p>
      </div>
    </a>

    <a href="index.php?controller=admin&action=evaluations"
       class="hero-card" style="text-align:left;align-items:flex-start;border-left:4px solid var(--ambre)">
      <div class="hero-card-icon icon-ambre">⭐</div>
      <div>
        <h2 style="font-size:1.05rem">Modérer les évaluations</h2>
        <p style="font-size:.84rem">Supprimer les avis inappropriés.</p>
      </div>
    </a>
  </div>

</div>
</body>
</html>
