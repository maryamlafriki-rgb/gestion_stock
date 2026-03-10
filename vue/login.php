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
<title>StockScan – Connexion</title>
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
      <p>Système de gestion de stock par code-barres</p>
    </div>

    <div class="auth-tabs">
      <a href="login.php" class="active">Connexion</a>
      <a href="inscription.php">Inscription</a>
    </div>

    <?php if (!empty($_SESSION['message']['text'])): ?>
      <div class="alert alert-<?= $_SESSION['message']['type'] === 'danger' ? 'danger' : ($_SESSION['message']['type'] === 'success' ? 'success' : 'warning') ?>">
        <i class='bx bx-info-circle'></i>
        <?= $_SESSION['message']['text'] ?>
      </div>
      <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <form action="../model/login.php" method="post">
      <div class="form-group">
        <label><i class='bx bx-envelope'></i> Adresse email</label>
        <input type="email" name="email" class="form-control" placeholder="votre@email.com" required autocomplete="email">
      </div>
      <div class="form-group">
        <label><i class='bx bx-lock'></i> Mot de passe</label>
        <input type="password" name="mot_de_passe" class="form-control" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-primary">
        <i class='bx bx-log-in'></i> Se connecter
      </button>
    </form>

    <div class="auth-footer">
      Pas encore de compte ? <a href="inscription.php">Créer un compte</a>
    </div>
  </div>
</div>
</body>
</html>
