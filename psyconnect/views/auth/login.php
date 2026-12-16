<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PsyConnect — Connexion</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="page-login">

<!-- GAUCHE : illustration violette -->
<div class="login-illustration">
  <div class="deco-circle"></div>
  <div class="ill-logo">PsyConnect</div>
  <h1 class="ill-title">Un espace pour<br>se retrouver.</h1>
  <p class="ill-sub">Connectez-vous avec des psychologues certifiés, en toute confidentialité et bienveillance.</p>
  <div class="ill-pills">
    <span class="pill">Anonymat total</span>
    <span class="pill">Psychologues certifiés</span>
    <span class="pill">Échanges sécurisés</span>
    <span class="pill">Disponibilités flexibles</span>
  </div>
</div>

<!-- DROITE : formulaires -->
<div class="login-form-panel">
  <div class="login-box">

    <?php if (!empty($erreur)): ?>
      <div class="alerte alerte-erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>
    <?php if (!empty($succes)): ?>
      <div class="alerte alerte-succes"><?= htmlspecialchars($succes) ?></div>
    <?php endif; ?>

    <!-- VUE CONNEXION -->
    <div id="vue-connexion">
      <p class="login-box-title">Bon retour.</p>
      <p class="login-box-sub">Sélectionnez votre profil pour continuer.</p>

      <div class="role-tabs">
        <button type="button" class="role-tab actif-patient" id="tab-patient" onclick="changerRole('patient')">
          <span class="tab-icon">👤</span>Patient
        </button>
        <button type="button" class="role-tab" id="tab-psy" onclick="changerRole('psy')">
          <span class="tab-icon">🩺</span>Psychologue
        </button>
        <button type="button" class="role-tab" id="tab-admin" onclick="changerRole('admin')">
          <span class="tab-icon">🔧</span>Admin
        </button>
      </div>

      <!-- Formulaire patient — séparé pour éviter le bug des champs en double -->
      <div id="panel-patient" class="role-panel actif">
        <form method="POST" action="index.php?controller=auth&action=login">
          <input type="hidden" name="role" value="patient">
          <div class="champ">
            <label>Pseudo</label>
            <input type="text" name="pseudo" placeholder="Votre pseudo" autocomplete="username">
          </div>
          <div class="champ">
            <label>Mot de passe</label>
            <input type="password" name="motDePasse" placeholder="••••••••" autocomplete="current-password">
          </div>
          <button type="submit" name="connexion" class="btn btn-violet btn-full">Se connecter</button>
        </form>
      </div>

      <!-- Formulaire psy -->
      <div id="panel-psy" class="role-panel">
        <form method="POST" action="index.php?controller=auth&action=login">
          <input type="hidden" name="role" value="psy">
          <div class="champ">
            <label>Email professionnel</label>
            <input type="email" name="email" placeholder="votre@email.com" autocomplete="email">
          </div>
          <div class="champ">
            <label>Mot de passe</label>
            <input type="password" name="motDePasse" placeholder="••••••••" autocomplete="current-password">
          </div>
          <button type="submit" name="connexion" class="btn btn-sauge btn-full">Se connecter</button>
        </form>
      </div>

      <!-- Formulaire admin -->
      <div id="panel-admin" class="role-panel">
        <form method="POST" action="index.php?controller=auth&action=login">
          <input type="hidden" name="role" value="admin">
          <div class="champ">
            <label>Mot de passe administrateur</label>
            <input type="password" name="motDePasse" placeholder="••••••••" autocomplete="current-password">
          </div>
          <button type="submit" name="connexion" class="btn btn-sombre btn-full">Accéder au panneau</button>
        </form>
      </div>

      <div class="switch-lien">
        Pas encore de compte ?
        <a onclick="afficherVue('vue-inscription-patient')">Créer un compte patient</a>
        &nbsp;·&nbsp;
        <a onclick="afficherVue('vue-inscription-psy')">Inscription psychologue</a>
      </div>
    </div>

    <!-- VUE INSCRIPTION PATIENT -->
    <div id="vue-inscription-patient" style="display:none">
      <p class="login-box-title">Créer un compte.</p>
      <p class="login-box-sub">Aucune information personnelle requise.</p>
      <div class="info-badge info-badge-violet">
        ✦ &nbsp;Votre identité reste totalement anonyme. Seul un pseudo vous identifie.
      </div>
      <form method="POST" action="index.php?controller=auth&action=login">
        <div class="champ">
          <label>Pseudo *</label>
          <input type="text" name="pseudo" placeholder="Choisissez un pseudo (min. 3 caractères)" required>
        </div>
        <div class="champ">
          <label>Mot de passe *</label>
          <input type="password" name="motDePasse" placeholder="Minimum 6 caractères" required>
        </div>
        <div class="champ">
          <label>Confirmer *</label>
          <input type="password" name="confirm" placeholder="Répétez le mot de passe" required>
        </div>
        <button type="submit" name="inscription_patient" class="btn btn-violet btn-full">Créer mon compte</button>
      </form>
      <div class="switch-lien">
        Déjà un compte ? <a onclick="afficherVue('vue-connexion')">Se connecter</a>
      </div>
    </div>

    <!-- VUE INSCRIPTION PSY -->
    <div id="vue-inscription-psy" style="display:none">
      <p class="login-box-title">Rejoignez-nous.</p>
      <p class="login-box-sub">Votre compte sera validé par un administrateur.</p>
      <div class="info-badge info-badge-ambre">
        ⏳ &nbsp;Après validation, vous pourrez recevoir des messages de patients.
      </div>
      <form method="POST" action="index.php?controller=auth&action=login">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 1rem">
          <div class="champ"><label>Nom *</label><input type="text" name="nom" placeholder="Votre nom" required></div>
          <div class="champ"><label>Prénom *</label><input type="text" name="prenom" placeholder="Votre prénom" required></div>
        </div>
        <div class="champ"><label>Email *</label><input type="email" name="email" placeholder="votre@email.com" required></div>
        <div class="champ"><label>Spécialité</label><input type="text" name="specialite" placeholder="Ex : Anxiété, Thérapie de couple…"></div>
        <div class="champ"><label>Biographie</label><textarea name="biographie" rows="3" placeholder="Décrivez votre approche…"></textarea></div>
        <div class="champ"><label>Mot de passe *</label><input type="password" name="motDePasse" placeholder="Minimum 6 caractères" required></div>
        <div class="champ"><label>Confirmer *</label><input type="password" name="confirm" placeholder="Répétez" required></div>
        <button type="submit" name="inscription_psy" class="btn btn-sauge btn-full">Envoyer ma demande</button>
      </form>
      <div class="switch-lien">
        Déjà un compte ? <a onclick="afficherVue('vue-connexion')">Se connecter</a>
      </div>
    </div>

  </div>
</div>

<script>
function afficherVue(id) {
  ['vue-connexion','vue-inscription-patient','vue-inscription-psy'].forEach(function(v){
    document.getElementById(v).style.display='none';
  });
  document.getElementById(id).style.display='block';
}

var roleActif = 'patient';
function changerRole(role) {
  document.querySelectorAll('.role-tab').forEach(function(t){
    t.classList.remove('actif-patient','actif-psy','actif-admin');
  });
  document.querySelectorAll('.role-panel').forEach(function(p){p.classList.remove('actif')});
  document.getElementById('tab-'+role).classList.add('actif-'+role);
  document.getElementById('panel-'+role).classList.add('actif');
  roleActif = role;
}
</script>
</body>
</html>
