<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PsyConnect — Découvrir</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<?php include 'views/layout/navbar.php'; ?>
<div class="page-contenu">

  <div class="page-header">
    <div>
      <h1>Nos psychologues</h1>
      <p>Trouvez le professionnel qui vous correspond</p>
    </div>
  </div>

  <?php if (!empty($erreur)): ?>
    <div class="alerte alerte-erreur"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>
  <?php if (!empty($succes)): ?>
    <div class="alerte alerte-succes"><?= htmlspecialchars($succes) ?></div>
  <?php endif; ?>

  <?php if (count($psys) === 0): ?>
    <div class="vide-msg">Aucun psychologue disponible pour le moment.</div>
  <?php endif; ?>

  <div class="grille-psy">
  <?php foreach ($psys as $psy): ?>
    <?php
      $idPsy        = $psy['idPsy'];
      $dejaContacte = in_array($idPsy, $psyContactes);
      $monEval      = $mesEvals[$idPsy] ?? null;
      $dispos       = $disposPsy[$idPsy] ?? [];
      $initiales    = strtoupper(substr($psy['prenom_psy'],0,1).substr($psy['nom_psy'],0,1));
      $noteArrondie = round($psy['noteMoyenne']);
    ?>
    <div class="carte-psy">
      <div class="psy-header">
        <div class="psy-avatar"><?= $initiales ?></div>
        <div class="psy-info-header">
          <h3>Dr.&nbsp;<?= htmlspecialchars($psy['prenom_psy'].' '.$psy['nom_psy']) ?></h3>
          <?php if (!empty($psy['specialite'])): ?>
            <span class="tag-specialite"><?= htmlspecialchars($psy['specialite']) ?></span>
          <?php endif; ?>
        </div>
      </div>

      <div class="etoiles">
        <span class="etoiles-icons">
          <?php for($i=1;$i<=5;$i++) echo $i<=$noteArrondie?'★':'☆'; ?>
        </span>
        <span class="etoiles-note"><?= number_format($psy['noteMoyenne'],1) ?>/5</span>
      </div>

      <?php if (!empty($psy['biographie'])): ?>
        <p class="psy-bio"><?= htmlspecialchars(substr($psy['biographie'],0,130)) ?>…</p>
      <?php endif; ?>

      <!-- Disponibilités — violet doux -->
      <div class="dispos-bloc">
        <div class="dispos-titre">Disponibilités</div>
        <?php if (count($dispos) === 0): ?>
          <span class="aucune-dispo">Aucune disponibilité renseignée</span>
        <?php else: ?>
          <ul class="dispos-liste">
            <?php foreach ($dispos as $d): ?>
              <li class="dispo-chip">
                <?= htmlspecialchars($d['jour']) ?>
                <?= htmlspecialchars(substr($d['heure_debut'],0,5)) ?>–<?= htmlspecialchars(substr($d['heure_fin'],0,5)) ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <!-- Actions -->
      <div class="carte-actions">
        <?php if (!$dejaContacte): ?>
          <button class="btn btn-violet btn-sm" onclick="ouvrirModal('modal-contact-<?= $idPsy ?>')">
            ✉&nbsp;Contacter
          </button>
        <?php else: ?>
          <a href="index.php?controller=patient&action=conversations&idPsy=<?= $idPsy ?>"
             class="btn btn-ghost btn-sm">💬&nbsp;Conversation</a>
          <?php if ($monEval === null): ?>
            <button class="btn btn-or btn-sm" onclick="ouvrirModal('modal-eval-<?= $idPsy ?>')">
              ★&nbsp;Évaluer
            </button>
          <?php else: ?>
            <span class="badge-note">✓&nbsp;Noté <?= $monEval['note'] ?>/5</span>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Modal contacter -->
    <div id="modal-contact-<?= $idPsy ?>" class="modal-overlay">
      <div class="modal-boite">
        <div class="modal-header">
          <h3>Contacter Dr.&nbsp;<?= htmlspecialchars($psy['prenom_psy']) ?></h3>
          <button class="modal-close" onclick="fermerModal('modal-contact-<?= $idPsy ?>')">✕</button>
        </div>
        <form method="POST">
          <input type="hidden" name="idPsy" value="<?= $idPsy ?>">
          <div class="champ">
            <label>Votre message</label>
            <textarea name="contenu" rows="5" placeholder="Bonjour Docteur, je souhaite…" required></textarea>
          </div>
          <div class="modal-footer">
            <button type="submit" name="contacter" class="btn btn-violet">Envoyer</button>
            <button type="button" class="btn btn-ghost" onclick="fermerModal('modal-contact-<?= $idPsy ?>')">Annuler</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal évaluer -->
    <div id="modal-eval-<?= $idPsy ?>" class="modal-overlay">
      <div class="modal-boite">
        <div class="modal-header">
          <h3>Évaluer Dr.&nbsp;<?= htmlspecialchars($psy['prenom_psy']) ?></h3>
          <button class="modal-close" onclick="fermerModal('modal-eval-<?= $idPsy ?>')">✕</button>
        </div>
        <form method="POST">
          <input type="hidden" name="idPsy" value="<?= $idPsy ?>">
          <div class="champ">
            <label>Votre note</label>
            <div class="note-selector">
              <?php for($i=1;$i<=5;$i++): ?>
                <label class="note-label">
                  <input type="radio" name="note" value="<?= $i ?>" required>
                  <div class="note-circle"><?= $i ?></div>
                </label>
              <?php endfor; ?>
            </div>
          </div>
          <div class="champ">
            <label>Commentaire <span style="color:var(--gris-moyen);text-transform:none;font-size:.75rem">(optionnel)</span></label>
            <textarea name="commentaire" rows="3" placeholder="Partagez votre expérience…"></textarea>
          </div>
          <div class="modal-footer">
            <button type="submit" name="evaluer" class="btn btn-or">Soumettre</button>
            <button type="button" class="btn btn-ghost" onclick="fermerModal('modal-eval-<?= $idPsy ?>')">Annuler</button>
          </div>
        </form>
      </div>
    </div>

  <?php endforeach; ?>
  </div>
</div>

<script>
function ouvrirModal(id){document.getElementById(id).classList.add('ouvert')}
function fermerModal(id){document.getElementById(id).classList.remove('ouvert')}
document.querySelectorAll('.modal-overlay').forEach(function(m){
  m.addEventListener('click',function(e){if(e.target===m)m.classList.remove('ouvert')});
});
</script>
</body>
</html>
