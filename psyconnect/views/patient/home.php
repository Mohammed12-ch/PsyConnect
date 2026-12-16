<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PsyConnect — Accueil</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="bg-patient">
<?php include 'views/layout/navbar.php'; ?>
<div class="hero-section">
  <h1>Bonjour,&nbsp;<em style="color:var(--violet)"><?= htmlspecialchars($_SESSION['nom']) ?></em> ✨</h1>
  <p class="hero-subtitle">Que souhaitez-vous faire aujourd'hui ?</p>
  <div class="hero-cards">
    <a href="index.php?controller=patient&action=decouvrir" class="hero-card hero-card-violet">
      <div class="hero-card-icon icon-violet">🔍</div>
      <h2>Découvrir</h2>
      <p>Parcourez les profils des psychologues certifiés et prenez contact.</p>
    </a>
    <a href="index.php?controller=patient&action=conversations" class="hero-card hero-card-violet">
      <div class="hero-card-icon icon-violet">💬</div>
      <h2>Mes conversations</h2>
      <p>Consultez vos échanges avec les professionnels contactés.</p>
    </a>
  </div>
</div>
</body>
</html>
