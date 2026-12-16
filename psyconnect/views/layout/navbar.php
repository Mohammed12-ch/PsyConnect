<?php // views/layout/navbar.php
$role = $_SESSION['role'] ?? '';
?>
<nav class="navbar">
  <div class="nav-brand">PsyConnect</div>
  <div class="nav-links">

    <?php if ($role === 'patient'): ?>
      <span class="nav-user">👤 <?= htmlspecialchars($_SESSION['nom']) ?></span>
      <div class="nav-sep"></div>
      <a href="index.php?controller=patient&action=home">Accueil</a>
      <a href="index.php?controller=patient&action=decouvrir">Découvrir</a>
      <a href="index.php?controller=patient&action=conversations">Conversations</a>

    <?php elseif ($role === 'psy'): ?>
      <span class="nav-user">🩺 Dr. <?= htmlspecialchars($_SESSION['nom']) ?></span>
      <div class="nav-sep"></div>
      <a href="index.php?controller=psy&action=home">Accueil</a>
      <a href="index.php?controller=psy&action=conversations">Conversations</a>
      <a href="index.php?controller=psy&action=disponibilites">Disponibilités</a>

    <?php elseif ($role === 'admin'): ?>
      <span class="nav-user">🔧 Administration</span>
      <div class="nav-sep"></div>
      <a href="index.php?controller=admin&action=home">Tableau de bord</a>
      <a href="index.php?controller=admin&action=validations">Psychologues</a>
      <a href="index.php?controller=admin&action=evaluations">Évaluations</a>
    <?php endif; ?>

    <div class="nav-sep"></div>
    <a href="index.php?controller=auth&action=logout" class="btn-logout">Déconnexion</a>
  </div>
</nav>
