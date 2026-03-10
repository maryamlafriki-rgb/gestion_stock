<?php include 'entete.php'; requireAdmin(); ?>

<?php
// Redirect si prise en charge vient d'être créée
if (!empty($_SESSION['redirect_pec'])) {
    $pec_id = $_SESSION['redirect_pec'];
    unset($_SESSION['redirect_pec']);
    echo "<script>setTimeout(() => { if(confirm('Prise en charge créée. Imprimer maintenant ?')) window.open('prise_en_charge.php?id=$pec_id','_blank'); }, 500);</script>";
}
$prises = getPriseEnCharge();
?>

<div class="card">
  <div class="card-header">
    <h3>Toutes les prises en charge</h3>
    <input type="text" id="search" class="form-control" placeholder="Rechercher..." style="width:220px; margin:0;">
  </div>
  <div class="card-body" style="padding: 0;">
    <?php if (empty($prises)): ?>
      <div class="empty-state"><i class='bx bx-receipt'></i><p>Aucune prise en charge</p></div>
    <?php else: ?>
    <div class="table-wrapper">
      <table id="table">
        <thead>
          <tr><th>#</th><th>Formateur</th><th>Article</th><th>Quantité</th><th>Date</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php foreach ($prises as $p): ?>
          <tr>
            <td style="color:#94a3b8; font-size:13px;"><?= str_pad($p['id'], 5, '0', STR_PAD_LEFT) ?></td>
            <td><strong><?= htmlspecialchars($p['formateur_prenom'] . ' ' . $p['formateur_nom']) ?></strong></td>
            <td><?= htmlspecialchars($p['nom_article']) ?></td>
            <td><?= $p['quantite'] ?></td>
            <td style="font-size:13px;"><?= date('d/m/Y H:i', strtotime($p['date_prise'])) ?></td>
            <td>
              <a href="prise_en_charge.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm" target="_blank">
                <i class='bx bx-printer'></i> Imprimer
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

<script>
document.getElementById('search').addEventListener('input', function() {
  const q = this.value.toLowerCase();
  document.querySelectorAll('#table tbody tr').forEach(r => {
    r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});
</script>

<?php include 'pied.php'; ?>
