<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PsyConnect — Évaluations</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<?php include 'views/layout/navbar.php'; ?>
<div class="page-contenu">

  <div class="page-header">
    <div>
      <h1>Modération des évaluations</h1>
      <p>Supprimez les avis inappropriés ou effacez les commentaires</p>
    </div>
  </div>

  <?php if (!empty($succes)): ?>
    <div class="alerte alerte-succes"><?= htmlspecialchars($succes) ?></div>
  <?php endif; ?>

  <?php if (count($evaluationsPsy) === 0): ?>
    <div class="vide-msg">Aucune évaluation à modérer pour le moment.</div>
  <?php endif; ?>

  <?php foreach ($evaluationsPsy as $groupe): ?>
    <?php $psy = $groupe['psy']; $evals = $groupe['evals']; ?>

    <div class="carte" style="margin-bottom:1.5rem;border-left:3px solid var(--sauge)">

      <!-- En-tête psy -->
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.2rem;padding-bottom:.95rem;border-bottom:1px solid var(--gris-perle)">
        <div style="display:flex;align-items:center;gap:.82rem">
          <div class="psy-avatar" style="width:44px;height:44px;border-radius:12px;font-size:.95rem">
            <?= strtoupper(substr($psy['prenom_psy'],0,1).substr($psy['nom_psy'],0,1)) ?>
          </div>
          <div>
            <h3 style="font-size:.98rem">Dr. <?= htmlspecialchars($psy['prenom_psy'].' '.$psy['nom_psy']) ?></h3>
            <?php if (!empty($psy['specialite'])): ?>
              <span class="tag-specialite"><?= htmlspecialchars($psy['specialite']) ?></span>
            <?php endif; ?>
          </div>
        </div>
        <span class="tag-note">★ Moyenne : <?= number_format($psy['noteMoyenne'],1) ?>/5</span>
      </div>

      <div class="tableau-wrapper">
        <table class="tableau">
          <thead>
            <tr><th>Patient</th><th>Note</th><th>Commentaire</th><th>Date</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php foreach ($evals as $eval): ?>
            <tr>
              <td style="font-weight:500;color:var(--violet)"><?= htmlspecialchars($eval['pseudo']) ?></td>
              <td>
                <span style="color:var(--ambre);letter-spacing:1px">
                  <?php for($i=1;$i<=5;$i++) echo $i<=$eval['note']?'★':'☆'; ?>
                </span>
                <span style="color:var(--gris-moyen);font-size:.77rem">&nbsp;(<?= $eval['note'] ?>/5)</span>
              </td>
              <td style="max-width:200px;font-size:.83rem">
                <?php if (!empty($eval['commentaire'])): ?>
                  <?= htmlspecialchars($eval['commentaire']) ?>
                <?php else: ?>
                  <em style="color:var(--gris-moyen)">Aucun commentaire</em>
                <?php endif; ?>
              </td>
              <td style="font-size:.79rem;white-space:nowrap;color:var(--gris-moyen)">
                <?= date('d/m/Y', strtotime($eval['date_eval'])) ?>
              </td>
              <td style="white-space:nowrap">
                <?php if (!empty($eval['commentaire'])): ?>
                  <form method="POST" style="display:inline" onsubmit="return confirm('Effacer le commentaire ?')">
                    <input type="hidden" name="idEvaluation" value="<?= $eval['idEvaluation'] ?>">
                    <button type="submit" name="effacer_commentaire" class="btn-warn-sm">✏ Commentaire</button>
                  </form>
                <?php endif; ?>
                <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer complètement ?')">
                  <input type="hidden" name="idEvaluation" value="<?= $eval['idEvaluation'] ?>">
                  <input type="hidden" name="idPsy" value="<?= $psy['idPsy'] ?>">
                  <button type="submit" name="supprimer_eval" class="btn-danger-sm">🗑 Supprimer</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endforeach; ?>

</div>
</body>
</html>
