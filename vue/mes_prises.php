<?php include 'entete.php'; requireFormateur(); ?>

<?php $prises = getPrisesEnChargeFormateur($user['id']); ?>

<div class="card">
  <div class="card-header">
    <h3>Mes prises en charge</h3>
  </div>
  <div class="card-body" style="padding: 0;">
    <?php if (empty($prises)): ?>
      <div class="empty-state">
        <i class='bx bx-receipt'></i>
        <p>Aucune prise en charge. <br>Faites une <a href="demande_formateur.php">demande</a> pour commencer.</p>
      </div>
    <?php else: ?>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr><th>#</th><th>Article</th><th>Quantité</th><th>Date</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php foreach ($prises as $p): ?>
          <tr>
            <td style="color:#94a3b8;"><?= str_pad($p['id'], 5, '0', STR_PAD_LEFT) ?></td>
            <td><strong><?= htmlspecialchars($p['nom_article']) ?></strong></td>
            <td><?= $p['quantite'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($p['date_prise'])) ?></td>
            <td>
              <a href="prise_en_charge.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">
                <i class='bx bx-printer'></i> Imprimer / Signer
              </a>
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
