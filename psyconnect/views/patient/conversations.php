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
    <div class="sidebar-header"><h3>Conversations</h3></div>
    <div class="sidebar-liste">
      <?php if (count($psyContactes) === 0): ?>
        <div class="sidebar-vide">Aucune conversation.<br><a href="index.php?controller=patient&action=decouvrir">Découvrir des psychologues →</a></div>
      <?php endif; ?>
      <?php foreach ($psyContactes as $p): ?>
        <?php
          $dernier = (new MessageModel())->getDernierMessage($_SESSION['user_id'], $p['idPsy']);
          $apercu  = $dernier ? substr($dernier['contenu'],0,35).'…' : '';
          $estActif = ($idPsySelectionne == $p['idPsy']);
        ?>
        <a href="index.php?controller=patient&action=conversations&idPsy=<?= $p['idPsy'] ?>"
           class="sidebar-item <?= $estActif ? 'actif-violet' : '' ?>">
          <div class="sidebar-avatar sidebar-avatar-violet">
            <?= strtoupper(substr($p['prenom_psy'],0,1).substr($p['nom_psy'],0,1)) ?>
          </div>
          <div>
            <div class="sidebar-nom">Dr.&nbsp;<?= htmlspecialchars($p['prenom_psy'].' '.$p['nom_psy']) ?></div>
            <div class="sidebar-apercu"><?= htmlspecialchars($apercu) ?></div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="chat-zone">
    <?php if ($idPsySelectionne === 0 || $psySelectionne === null): ?>
      <div class="chat-vide">
        <div class="chat-vide-icon">💬</div>
        <p>Sélectionnez une conversation</p>
      </div>
    <?php else: ?>
      <div class="chat-entete">
        <div class="chat-entete-avatar" style="background:linear-gradient(135deg,var(--violet),var(--violet-fonce))">
          <?= strtoupper(substr($psySelectionne['prenom_psy'],0,1).substr($psySelectionne['nom_psy'],0,1)) ?>
        </div>
        <div class="chat-entete-info">
          <h3>Dr.&nbsp;<?= htmlspecialchars($psySelectionne['prenom_psy'].' '.$psySelectionne['nom_psy']) ?></h3>
          <span><?= htmlspecialchars($psySelectionne['specialite'] ?? 'Psychologue') ?></span>
        </div>
      </div>

      <div class="zone-messages" id="zone-messages">
        <?php foreach ($messages as $msg): ?>
          <div class="message <?= $msg['envoyePar']==='patient' ? 'msg-envoye msg-patient-envoye' : 'msg-recu' ?>">
            <div class="msg-bulle"><?= htmlspecialchars($msg['contenu']) ?></div>
            <div class="msg-date"><?= date('d/m H:i', strtotime($msg['date_envoi'])) ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <form method="POST" class="chat-formulaire">
        <input type="hidden" name="idPsy" value="<?= $idPsySelectionne ?>">
        <textarea name="contenu" placeholder="Écrivez votre message…" rows="2" required></textarea>
        <button type="submit" name="envoyer" class="btn btn-violet">Envoyer&nbsp;➤</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<script>var z=document.getElementById('zone-messages');if(z)z.scrollTop=z.scrollHeight;</script>
</body>
</html>
