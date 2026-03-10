<?php
include_once '../model/function.php';
requireAuth();

$current_page = basename($_SERVER['PHP_SELF']);
$user = $_SESSION['user'];

$pending_demandes = isAdmin() ? countDemandesEnAttente() : 0;
$pending_formateurs = isAdmin() ? countFormateursEnAttente() : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>StockScan – <?= ucfirst(str_replace(['.php','_admin','_formateur'], ['','',''], $current_page)) ?></title>
<link rel="stylesheet" href="../public/css/style.css">
<link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
  <a href="<?= isAdmin() ? 'dashboard_admin.php' : 'dashboard_formateur.php' ?>" class="sidebar-logo">
    <div class="logo-icon"><i class='bx bx-scan'></i></div>
    <span class="logo-text">StockScan</span>
  </a>

  <?php if (isAdmin()): ?>
  <ul class="sidebar-nav">
    <li><div class="sidebar-section-title">Principal</div></li>
    <li><a href="dashboard_admin.php" class="<?= $current_page === 'dashboard_admin.php' ? 'active' : '' ?>">
      <i class='bx bxs-dashboard'></i><span class="link-text">Tableau de bord</span></a></li>
    
    <li><div class="sidebar-section-title">Gestion</div></li>
    <li><a href="articles_admin.php" class="<?= $current_page === 'articles_admin.php' ? 'active' : '' ?>">
      <i class='bx bx-box'></i><span class="link-text">Articles & Stock</span></a></li>
    <li><a href="demandes_admin.php" class="<?= $current_page === 'demandes_admin.php' ? 'active' : '' ?>">
      <i class='bx bx-list-check'></i><span class="link-text">Demandes</span>
      <?php if ($pending_demandes > 0): ?><span class="badge-nav"><?= $pending_demandes ?></span><?php endif; ?>
    </a></li>
    <li><a href="prises_en_charge_admin.php" class="<?= $current_page === 'prises_en_charge_admin.php' ? 'active' : '' ?>">
      <i class='bx bx-receipt'></i><span class="link-text">Prises en charge</span></a></li>
    <li><a href="formateurs_admin.php" class="<?= $current_page === 'formateurs_admin.php' ? 'active' : '' ?>">
      <i class='bx bx-group'></i><span class="link-text">Formateurs</span>
      <?php if ($pending_formateurs > 0): ?><span class="badge-nav"><?= $pending_formateurs ?></span><?php endif; ?>
    </a></li>
    <li><a href="mouvements_admin.php" class="<?= $current_page === 'mouvements_admin.php' ? 'active' : '' ?>">
      <i class='bx bx-transfer'></i><span class="link-text">Mouvements</span></a></li>
  </ul>

  <?php else: ?>
  <ul class="sidebar-nav">
    <li><div class="sidebar-section-title">Mon espace</div></li>
    <li><a href="dashboard_formateur.php" class="<?= $current_page === 'dashboard_formateur.php' ? 'active' : '' ?>">
      <i class='bx bxs-dashboard'></i><span class="link-text">Tableau de bord</span></a></li>
    <li><a href="scanner_formateur.php" class="<?= $current_page === 'scanner_formateur.php' ? 'active' : '' ?>">
      <i class='bx bx-barcode-reader'></i><span class="link-text">Scanner article</span></a></li>
    <li><a href="demande_formateur.php" class="<?= $current_page === 'demande_formateur.php' ? 'active' : '' ?>">
      <i class='bx bx-send'></i><span class="link-text">Faire une demande</span></a></li>
    <li><a href="mes_demandes.php" class="<?= $current_page === 'mes_demandes.php' ? 'active' : '' ?>">
      <i class='bx bx-list-ul'></i><span class="link-text">Mes demandes</span></a></li>
    <li><a href="mes_prises.php" class="<?= $current_page === 'mes_prises.php' ? 'active' : '' ?>">
      <i class='bx bx-receipt'></i><span class="link-text">Mes prises en charge</span></a></li>
  </ul>
  <?php endif; ?>

  <div class="sidebar-footer">
    <a href="../model/logout.php">
      <i class='bx bx-log-out'></i>
      <span class="link-text">Déconnexion</span>
    </a>
  </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content" id="mainContent">
  <div class="topbar hidden-print">
    <div class="topbar-left">
      <button class="toggle-btn" id="toggleBtn"><i class='bx bx-menu'></i></button>
      <span class="page-title">
        <?php
        $titles = [
          'dashboard_admin.php' => 'Tableau de bord',
          'dashboard_formateur.php' => 'Mon tableau de bord',
          'articles_admin.php' => 'Articles & Stock',
          'demandes_admin.php' => 'Gestion des demandes',
          'prises_en_charge_admin.php' => 'Prises en charge',
          'formateurs_admin.php' => 'Gestion des formateurs',
          'mouvements_admin.php' => 'Mouvements de stock',
          'scanner_formateur.php' => 'Scanner un article',
          'demande_formateur.php' => 'Nouvelle demande',
          'mes_demandes.php' => 'Mes demandes',
          'mes_prises.php' => 'Mes prises en charge',
          'prise_en_charge.php' => 'Prise en charge',
        ];
        echo $titles[$current_page] ?? 'StockScan';
        ?>
      </span>
    </div>
    <div class="topbar-right">
      <div class="topbar-user">
        <div class="user-avatar">
          <?= strtoupper(substr($user['nom'], 0, 1) . substr($user['prenom'], 0, 1)) ?>
        </div>
        <div>
          <div class="user-name"><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></div>
          <div class="user-role"><?= $user['role'] === 'admin' ? 'Chef de Pôle' : 'Formateur' ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="page-content">
    <?php if (!empty($_SESSION['message']['text'])): ?>
      <div class="alert alert-<?= $_SESSION['message']['type'] === 'danger' ? 'danger' : ($_SESSION['message']['type'] === 'success' ? 'success' : ($_SESSION['message']['type'] === 'warning' ? 'warning' : 'info')) ?>">
        <i class='bx bx-info-circle'></i>
        <?= $_SESSION['message']['text'] ?>
      </div>
      <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
