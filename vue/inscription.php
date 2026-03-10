<?php
include_once '../model/function.php';
if (isConnected()) {
    header('Location: ' . (isAdmin() ? 'dashboard_admin.php' : 'dashboard_formateur.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>StockScan – Inscription</title>
<link rel="stylesheet" href="../public/css/style.css">
<link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="logo-circle"><i class='bx bx-scan'></i></div>
      <h1>StockScan</h1>
      <p>Créer votre compte formateur</p>
    </div>

    <div class="auth-tabs">
      <a href="login.php">Connexion</a>
      <a href="inscription.php" class="active">Inscription</a>
    </div>

    <?php if (!empty($_SESSION['message']['text'])): ?>
      <div class="alert alert-<?= $_SESSION['message']['type'] === 'danger' ? 'danger' : ($_SESSION['message']['type'] === 'success' ? 'success' : 'warning') ?>">
        <i class='bx bx-info-circle'></i>
        <?= $_SESSION['message']['text'] ?>
      </div>
      <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <form action="../model/inscription.php" method="post">
      <div class="form-row">
        <div class="form-group">
          <label>Nom</label>
          <input type="text" name="nom" class="form-control" placeholder="Votre nom" required>
        </div>
        <div class="form-group">
          <label>Prénom</label>
          <input type="text" name="prenom" class="form-control" placeholder="Votre prénom" required>
        </div>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" placeholder="votre@email.com" required>
      </div>
      <div class="form-group">
        <label>Téléphone</label>
        <input type="tel" name="telephone" class="form-control" placeholder="+212 6XX XXX XXX">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Mot de passe</label>
          <input type="password" name="mot_de_passe" class="form-control" placeholder="••••••••" required minlength="6">
        </div>
        <div class="form-group">
          <label>Confirmer</label>
          <input type="password" name="confirm_mdp" class="form-control" placeholder="••••••••" required>
        </div>
      </div>
      <button type="submit" class="btn btn-primary">
        <i class='bx bx-user-plus'></i> Créer mon compte
      </button>
    </form>

    <div class="auth-footer">
      Après inscription, votre compte sera validé par le chef de pôle.
    </div>
  </div>
</div>
</body>
</html>
