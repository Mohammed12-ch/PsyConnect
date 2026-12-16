<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PsyConnect — Espace Psychologue</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="bg-psy">
<?php include 'views/layout/navbar.php'; ?>

<?php if ($psy['statut'] === 'en_attente'): ?>
  <div class="statut-page">
    <div class="statut-card statut-attente">
      <div class="statut-icon-wrap">⏳</div>
      <h2>Compte en attente de validation</h2>
      <p>Votre profil est en cours de vérification par notre équipe. Vous serez notifié dès la validation.</p>
    </div>
  </div>

<?php elseif ($psy['statut'] === 'refuse'): ?>
  <div class="statut-page">
    <div class="statut-card statut-refuse">
      <div class="statut-icon-wrap">✕</div>
      <h2>Demande refusée</h2>
      <p>Votre demande n'a pas pu être acceptée. Contactez l'administration pour plus d'informations.</p>
    </div>
  </div>

<?php elseif ($psy['statut'] === 'bloque'): ?>
  <div class="statut-page">
    <div class="statut-card statut-bloque">
      <div class="statut-icon-wrap">🚫</div>
      <h2>Compte suspendu</h2>
      <p>Votre accès a été temporairement suspendu. Veuillez contacter l'administration.</p>
    </div>
  </div>

<?php else: ?>
  <div class="hero-section">
    <h1>Bonjour, Dr.&nbsp;<em style="color:var(--sauge)"><?= htmlspecialchars($_SESSION['nom']) ?></em> 🌿</h1>
    <p class="hero-subtitle">Bienvenue dans votre espace professionnel.</p>
    <div class="hero-cards">
      <a href="index.php?controller=psy&action=conversations" class="hero-card hero-card-sauge">
        <div class="hero-card-icon icon-sauge">💬</div>
        <h2>Conversations</h2>
        <p>Consultez et répondez aux messages de vos patients.</p>
      </a>
      <a href="index.php?controller=psy&action=disponibilites" class="hero-card hero-card-sauge">
        <div class="hero-card-icon icon-ambre">📅</div>
        <h2>Disponibilités</h2>
        <p>Gérez vos créneaux horaires visibles par les patients.</p>
      </a>
    </div>
  </div>
<?php endif; ?>

</body>
</html>
