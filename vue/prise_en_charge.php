<?php include 'entete.php'; requireAuth(); ?>

<?php
if (empty($_GET['id'])) {
    header('Location: dashboard_' . $user['role'] . '.php'); exit;
}
$pec = getPriseEnCharge($_GET['id']);
if (!$pec) {
    $_SESSION['message']['text'] = "Prise en charge introuvable";
    $_SESSION['message']['type'] = "danger";
    header('Location: dashboard_' . $user['role'] . '.php'); exit;
}
// Sécurité: formateur ne peut voir que ses propres PEC
if (isFormateur() && $pec['id_formateur'] != $user['id']) {
    header('Location: mes_prises.php'); exit;
}
?>

<div class="pec-page">
  <div style="margin-bottom: 16px; display:flex; gap:12px;" class="hidden-print">
    <button onclick="window.print()" class="btn btn-primary">
      <i class='bx bx-printer'></i> Imprimer
    </button>
    <a href="javascript:history.back()" class="btn btn-secondary">
      <i class='bx bx-arrow-back'></i> Retour
    </a>
  </div>

  <div class="pec-document">
    <!-- En-tête -->
    <div class="pec-header">
      <div>
        <div class="pec-title">PRISE EN CHARGE</div>
        <div class="pec-subtitle">Bon de récupération de matériel</div>
      </div>
      <div style="text-align:right;">
        <div style="font-size:20px; font-weight:700; color:#1e3a5f;">StockScan</div>
        <div style="font-size:13px; color:#64748b;">N° <?= str_pad($pec['id'], 5, '0', STR_PAD_LEFT) ?></div>
        <div style="font-size:13px; color:#64748b;">Date: <?= date('d/m/Y à H:i', strtotime($pec['date_prise'])) ?></div>
      </div>
    </div>

    <hr style="border: none; border-top: 2px solid #1e3a5f; margin: 20px 0;">

    <!-- Formateur -->
    <div class="pec-section">
      <h4>Informations du formateur</h4>
      <div class="pec-field">
        <span class="field-label">Nom complet</span>
        <span class="field-value"><?= htmlspecialchars($pec['formateur_prenom'] . ' ' . $pec['formateur_nom']) ?></span>
      </div>
      <div class="pec-field">
        <span class="field-label">Téléphone</span>
        <span class="field-value"><?= htmlspecialchars($pec['formateur_tel'] ?? '-') ?></span>
      </div>
    </div>

    <!-- Article -->
    <div class="pec-section">
      <h4>Détail du matériel récupéré</h4>
      <div class="pec-field">
        <span class="field-label">Désignation</span>
        <span class="field-value"><?= htmlspecialchars($pec['nom_article']) ?></span>
      </div>
      <div class="pec-field">
        <span class="field-label">Catégorie</span>
        <span class="field-value"><?= htmlspecialchars($pec['libelle_categorie']) ?></span>
      </div>
      <div class="pec-field">
        <span class="field-label">Code-barres</span>
        <span class="field-value"><code><?= htmlspecialchars($pec['code_barre']) ?></code></span>
      </div>
      <div class="pec-field">
        <span class="field-label">Quantité récupérée</span>
        <span class="field-value" style="font-size: 18px; color: #1e3a5f; font-weight:700;"><?= $pec['quantite'] ?> unité(s)</span>
      </div>
      <?php if ($pec['motif']): ?>
      <div class="pec-field">
        <span class="field-label">Motif</span>
        <span class="field-value" style="max-width:300px; text-align:right;"><?= htmlspecialchars($pec['motif']) ?></span>
      </div>
      <?php endif; ?>
    </div>

    <!-- Validé par -->
    <div class="pec-section">
      <h4>Validé par</h4>
      <div class="pec-field">
        <span class="field-label">Chef de pôle</span>
        <span class="field-value"><?= htmlspecialchars($pec['admin_prenom'] . ' ' . $pec['admin_nom']) ?></span>
      </div>
      <div class="pec-field">
        <span class="field-label">Date de demande</span>
        <span class="field-value"><?= date('d/m/Y', strtotime($pec['date_demande'])) ?></span>
      </div>
      <div class="pec-field">
        <span class="field-label">Date de remise</span>
        <span class="field-value"><?= date('d/m/Y à H:i', strtotime($pec['date_prise'])) ?></span>
      </div>
    </div>

    <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 24px 0;">

    <!-- Signatures -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 30px;">
      <div>
        <h4 style="font-size:12px; text-transform:uppercase; letter-spacing:1px; color:#64748b; margin-bottom:16px;">
          Signature du formateur
        </h4>
        <div class="signature-box">
          <p>Je certifie avoir récupéré le matériel<br>mentionné ci-dessus</p>
          <div class="signature-line"></div>
          <p style="margin-top:8px; font-size:12px;"><?= htmlspecialchars($pec['formateur_prenom'] . ' ' . $pec['formateur_nom']) ?></p>
        </div>
      </div>
      <div>
        <h4 style="font-size:12px; text-transform:uppercase; letter-spacing:1px; color:#64748b; margin-bottom:16px;">
          Cachet du chef de pôle
        </h4>
        <div class="signature-box">
          <p>Remis et approuvé par</p>
          <div class="signature-line"></div>
          <p style="margin-top:8px; font-size:12px;"><?= htmlspecialchars($pec['admin_prenom'] . ' ' . $pec['admin_nom']) ?></p>
        </div>
      </div>
    </div>

    <div style="margin-top: 30px; padding: 12px; background: #f8fafc; border-radius: 8px; text-align:center; font-size: 12px; color: #94a3b8;">
      Document généré par StockScan — Système de gestion de stock par code-barres
    </div>
  </div>
</div>

<?php include 'pied.php'; ?>
