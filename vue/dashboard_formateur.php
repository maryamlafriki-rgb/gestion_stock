<?php include 'entete.php'; requireFormateur(); ?>

<?php
$mes_demandes = getDemandesFormateur($user['id']);
$mes_prises = getPrisesEnChargeFormateur($user['id']);
$en_attente = array_filter($mes_demandes, fn($d) => $d['statut'] === 'en_attente');
$acceptees = array_filter($mes_demandes, fn($d) => $d['statut'] === 'acceptee');
?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon blue"><i class='bx bx-send'></i></div>
    <div class="stat-info">
      <div class="stat-label">Total mes demandes</div>
      <div class="stat-value"><?= count($mes_demandes) ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon orange"><i class='bx bx-time'></i></div>
    <div class="stat-info">
      <div class="stat-label">En attente</div>
      <div class="stat-value"><?= count($en_attente) ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green"><i class='bx bx-check-circle'></i></div>
    <div class="stat-info">
      <div class="stat-label">Acceptées</div>
      <div class="stat-value"><?= count($acceptees) ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon purple"><i class='bx bx-receipt'></i></div>
    <div class="stat-info">
      <div class="stat-label">Prises en charge</div>
      <div class="stat-value"><?= count($mes_prises) ?></div>
    </div>
  </div>
</div>

<!-- Actions rapides -->
<div style="display:flex; gap:14px; margin-bottom:24px; flex-wrap:wrap;">
  <a href="scanner_formateur.php" class="btn btn-primary">
    <i class='bx bx-barcode-reader'></i> Scanner un article
  </a>
  <a href="demande_formateur.php" class="btn btn-success">
    <i class='bx bx-plus'></i> Nouvelle demande
  </a>
  <a href="mes_prises.php" class="btn btn-secondary">
    <i class='bx bx-receipt'></i> Mes prises en charge
  </a>
</div>

<!-- Dernières demandes -->
<div class="card">
  <div class="card-header">
    <h3>Mes dernières demandes</h3>
    <a href="mes_demandes.php" class="btn btn-outline btn-sm">Voir toutes</a>
  </div>
  <div class="card-body" style="padding: 0;">
    <?php if (empty($mes_demandes)): ?>
      <div class="empty-state">
        <i class='bx bx-send'></i>
        <p>Vous n'avez pas encore fait de demande.<br>
        <a href="demande_formateur.php" class="btn btn-primary" style="margin-top:12px; display:inline-flex;">
          Faire une demande</a></p>
      </div>
    <?php else: ?>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Article</th>
            <th>Quantité</th>
            <th>Date</th>
            <th>Statut</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (array_slice($mes_demandes, 0, 6) as $d): ?>
          <tr>
            <td><strong><?= htmlspecialchars($d['nom_article']) ?></strong></td>
            <td><?= $d['quantite_demandee'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($d['date_demande'])) ?></td>
            <td>
              <?php if ($d['statut'] === 'en_attente'): ?>
                <span class="badge badge-warning"><i class='bx bx-time'></i> En attente</span>
              <?php elseif ($d['statut'] === 'acceptee'): ?>
                <span class="badge badge-success"><i class='bx bx-check'></i> Acceptée</span>
              <?php else: ?>
                <span class="badge badge-danger"><i class='bx bx-x'></i> Refusée</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($d['statut'] === 'acceptee'): ?>
                <?php
                // Trouver la prise en charge liée
                global $connexion;
                $pec = $connexion->prepare("SELECT id FROM prise_en_charge WHERE id_demande=?");
                $pec->execute([$d['id']]);
                $pec_row = $pec->fetch();
                if ($pec_row): ?>
                  <a href="prise_en_charge.php?id=<?= $pec_row['id'] ?>" class="btn btn-success btn-sm">
                    <i class='bx bx-printer'></i> Imprimer PEC
                  </a>
                <?php endif; ?>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include 'pied.php'; ?>
