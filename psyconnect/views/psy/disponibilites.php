<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PsyConnect — Disponibilités</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="bg-psy">
<?php include 'views/layout/navbar.php'; ?>
<div class="page-contenu">

  <div class="page-header">
    <div>
      <h1 style="color:var(--sauge-fonce)">📅 Mes disponibilités</h1>
      <p>Vos créneaux sont affichés aux patients sur votre profil</p>
    </div>
  </div>

  <?php if (!empty($erreur)): ?>
    <div class="alerte alerte-erreur"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>
  <?php if (!empty($succes)): ?>
    <div class="alerte alerte-succes"><?= htmlspecialchars($succes) ?></div>
  <?php endif; ?>

  <div class="deux-col">

    <!-- Formulaire ajout -->
    <div class="carte">
      <div class="carte-titre">Ajouter un créneau</div>
      <form method="POST">
        <div class="champ champ-sauge">
          <label>Jour *</label>
          <select name="jour" required>
            <option value="">— Sélectionner —</option>
            <?php foreach (['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'] as $j): ?>
              <option value="<?= $j ?>"><?= $j ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 1rem">
          <div class="champ champ-sauge">
            <label>Début *</label>
            <input type="time" name="heure_debut" required>
          </div>
          <div class="champ champ-sauge">
            <label>Fin *</label>
            <input type="time" name="heure_fin" required>
          </div>
        </div>
        <button type="submit" name="ajouter" class="btn btn-sauge btn-full">+ Ajouter</button>
      </form>
    </div>

    <!-- Liste des créneaux -->
    <div class="carte">
      <div class="carte-titre">Créneaux enregistrés</div>
      <?php if (count($dispos) === 0): ?>
        <div class="vide-msg">Aucun créneau pour le moment.</div>
      <?php else: ?>
        <div class="tableau-wrapper">
          <table class="tableau">
            <thead>
              <tr><th>Jour</th><th>Début</th><th>Fin</th><th></th></tr>
            </thead>
            <tbody>
              <?php foreach ($dispos as $d): ?>
              <tr>
                <td style="font-weight:500;color:var(--sauge-fonce)"><?= htmlspecialchars($d['jour']) ?></td>
                <td><?= htmlspecialchars(substr($d['heure_debut'],0,5)) ?></td>
                <td><?= htmlspecialchars(substr($d['heure_fin'],0,5)) ?></td>
                <td>
                  <form method="POST" onsubmit="return confirm('Supprimer ce créneau ?')">
                    <input type="hidden" name="idDispo" value="<?= $d['idDispo'] ?>">
                    <button type="submit" name="supprimer" class="btn-danger-sm">🗑 Supprimer</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

  </div>
</div>
</body>
</html>
