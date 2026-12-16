<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PsyConnect — Conversations</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<?php include 'views/layout/navbar.php'; ?>
<div class="page-chat">

  <div class="chat-sidebar">
    <div class="sidebar-header"><h3>Patients</h3></div>
    <div class="sidebar-liste">
      <?php if (count($patientsContactes) === 0): ?>
        <div class="sidebar-vide">Aucune conversation pour le moment.</div>
      <?php endif; ?>
      <?php foreach ($patientsContactes as $p): ?>
        <?php
          $dernier = (new MessageModel())->getDernierMessage($p['idPatient'], $_SESSION['user_id']);
          $apercu  = $dernier ? substr($dernier['contenu'],0,35).'…' : '';
          $estActif = ($idPatientSelectionne == $p['idPatient']);
        ?>
        <a href="index.php?controller=psy&action=conversations&idPatient=<?= $p['idPatient'] ?>"
           class="sidebar-item <?= $estActif ? 'actif-sauge' : '' ?>">
          <div class="sidebar-avatar sidebar-avatar-sauge">
            <?= strtoupper(substr($p['pseudo'],0,2)) ?>
          </div>
          <div>
            <div class="sidebar-nom"><?= htmlspecialchars($p['pseudo']) ?></div>
            <div class="sidebar-apercu"><?= htmlspecialchars($apercu) ?></div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="chat-zone">
    <?php if ($idPatientSelectionne === 0 || $patientSelectionne === null): ?>
      <div class="chat-vide">
        <div class="chat-vide-icon">💬</div>
        <p>Sélectionnez un patient pour voir la conversation</p>
      </div>
    <?php else: ?>
      <div class="chat-entete">
        <div class="chat-entete-avatar" style="background:linear-gradient(135deg,var(--sauge),var(--sauge-fonce))">
          <?= strtoupper(substr($patientSelectionne['pseudo'],0,2)) ?>
        </div>
        <div class="chat-entete-info">
          <h3><?= htmlspecialchars($patientSelectionne['pseudo']) ?></h3>
          <span>Patient</span>
        </div>
      </div>

      <div class="zone-messages" id="zone-messages">
        <?php foreach ($messages as $msg): ?>
          <div class="message <?= $msg['envoyePar']==='psychologue' ? 'msg-envoye msg-psy-envoye' : 'msg-recu' ?>">
            <div class="msg-bulle"><?= htmlspecialchars($msg['contenu']) ?></div>
            <div class="msg-date"><?= date('d/m H:i', strtotime($msg['date_envoi'])) ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <form method="POST" class="chat-formulaire chat-psy">
        <input type="hidden" name="idPatient" value="<?= $idPatientSelectionne ?>">
        <textarea name="contenu" placeholder="Votre réponse…" rows="2" required></textarea>
        <button type="submit" name="envoyer" class="btn btn-sauge">Envoyer&nbsp;➤</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<script>var z=document.getElementById('zone-messages');if(z)z.scrollTop=z.scrollHeight;</script>
</body>
</html>
