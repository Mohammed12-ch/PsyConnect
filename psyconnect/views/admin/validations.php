<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PsyConnect — Gestion des psychologues</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<?php include 'views/layout/navbar.php'; ?>
<div class="page-contenu">

  <div class="page-header">
    <div>
      <h1>Gestion des psychologues</h1>
      <p>Validez, refusez ou bloquez les comptes professionnels</p>
    </div>
  </div>

  <?php if (!empty($succes)): ?>
    <div class="alerte alerte-succes"><?= htmlspecialchars($succes) ?></div>
  <?php endif; ?>

  <!-- EN ATTENTE — bordure ambre -->
  <div class="section-titre" style="color:var(--ambre)">
    ⏳ En attente de validation
    <span style="font-family:'DM Sans',sans-serif;font-size:.8rem;color:var(--gris-moyen)">(<?= count($psyEnAttente) ?>)</span>
  </div>

  <?php if (count($psyEnAttente) === 0): ?>
    <div class="vide-msg" style="border-color:var(--ambre-bg2);margin-bottom:2rem">Aucune demande en attente. 🎉</div>
  <?php else: ?>
    <div class="tableau-wrapper" style="margin-bottom:2rem;border-color:var(--ambre-bg2)">
      <table class="tableau">
        <thead style="background:var(--ambre)!important">
          <tr style="background:var(--ambre)">
            <th style="background:var(--ambre)">Psychologue</th>
            <th style="background:var(--ambre)">Email</th>
            <th style="background:var(--ambre)">Spécialité</th>
            <th style="background:var(--ambre)">Biographie</th>
            <th style="background:var(--ambre)">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($psyEnAttente as $psy): ?>
          <tr>
            <td><strong style="color:var(--encre)">Dr. <?= htmlspecialchars($psy['prenom_psy'].' '.$psy['nom_psy']) ?></strong></td>
            <td><?= htmlspecialchars($psy['email_psy']) ?></td>
            <td>
              <?php if (!empty($psy['specialite'])): ?>
                <span class="tag-specialite"><?= htmlspecialchars($psy['specialite']) ?></span>
              <?php else: ?> — <?php endif; ?>
            </td>
            <td style="max-width:220px;font-size:.81rem;color:var(--gris-texte)"
                title="<?= htmlspecialchars($psy['biographie'] ?? '') ?>">
              <?= htmlspecialchars(substr($psy['biographie'] ?? '',0,65)) ?>…
            </td>
            <td style="white-space:nowrap">
              <form method="POST" style="display:inline">
                <input type="hidden" name="idPsy" value="<?= $psy['idPsy'] ?>">
                <input type="hidden" name="statut" value="valide">
                <button type="submit" name="changer_statut" class="btn-success-sm">✓ Valider</button>
              </form>
              <form method="POST" style="display:inline" onsubmit="return confirm('Refuser ce psychologue ?')">
                <input type="hidden" name="idPsy" value="<?= $psy['idPsy'] ?>">
                <input type="hidden" name="statut" value="refuse">
                <button type="submit" name="changer_statut" class="btn-danger-sm">✕ Refuser</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <!-- ACTIFS — bordure sauge -->
  <div class="section-titre" style="color:var(--sauge-fonce)">
    🌿 Psychologues actifs
    <span style="font-family:'DM Sans',sans-serif;font-size:.8rem;color:var(--gris-moyen)">(<?= count($psyValides) ?>)</span>
  </div>

  <?php if (count($psyValides) === 0): ?>
    <div class="vide-msg" style="margin-bottom:2rem">Aucun psychologue validé.</div>
  <?php else: ?>
    <div class="tableau-wrapper" style="margin-bottom:2rem">
      <table class="tableau">
        <thead><tr><th>Psychologue</th><th>Email</th><th>Note</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($psyValides as $psy): ?>
          <tr>
            <td><strong style="color:var(--encre)">Dr. <?= htmlspecialchars($psy['prenom_psy'].' '.$psy['nom_psy']) ?></strong></td>
            <td><?= htmlspecialchars($psy['email_psy']) ?></td>
            <td><span class="tag-note">★ <?= number_format($psy['noteMoyenne'],1) ?>/5</span></td>
            <td>
              <form method="POST" onsubmit="return confirm('Bloquer ce psychologue ?')">
                <input type="hidden" name="idPsy" value="<?= $psy['idPsy'] ?>">
                <input type="hidden" name="statut" value="bloque">
                <button type="submit" name="changer_statut" class="btn-warn-sm">🚫 Bloquer</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <!-- BLOQUÉS — bordure rose -->
  <div class="section-titre" style="color:var(--rose)">
    🚫 Psychologues bloqués
    <span style="font-family:'DM Sans',sans-serif;font-size:.8rem;color:var(--gris-moyen)">(<?= count($psyBloques) ?>)</span>
  </div>

  <?php if (count($psyBloques) === 0): ?>
    <div class="vide-msg">Aucun compte bloqué.</div>
  <?php else: ?>
    <div class="tableau-wrapper" style="border-color:var(--rose-bg2)">
      <table class="tableau">
        <thead><tr>
          <th style="background:var(--rose)">Psychologue</th>
          <th style="background:var(--rose)">Email</th>
          <th style="background:var(--rose)">Action</th>
        </tr></thead>
        <tbody>
          <?php foreach ($psyBloques as $psy): ?>
          <tr style="background:var(--rose-bg)">
            <td><strong style="color:var(--rose)">Dr. <?= htmlspecialchars($psy['prenom_psy'].' '.$psy['nom_psy']) ?></strong></td>
            <td><?= htmlspecialchars($psy['email_psy']) ?></td>
            <td>
              <form method="POST">
                <input type="hidden" name="idPsy" value="<?= $psy['idPsy'] ?>">
                <input type="hidden" name="statut" value="valide">
                <button type="submit" name="changer_statut" class="btn-success-sm">🔓 Débloquer</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

</div>
</body>
</html>
