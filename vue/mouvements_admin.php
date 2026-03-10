<?php include 'entete.php'; requireAdmin(); ?>

<?php $mouvements = getMouvements(100); ?>

<div class="card">
  <div class="card-header">
    <h3>Historique des mouvements de stock</h3>
    <input type="text" id="search" class="form-control" placeholder="Rechercher..." style="width:220px; margin:0;">
  </div>
  <div class="card-body" style="padding: 0;">
    <?php if (empty($mouvements)): ?>
      <div class="empty-state"><i class='bx bx-transfer'></i><p>Aucun mouvement enregistré</p></div>
    <?php else: ?>
    <div class="table-wrapper">
      <table id="table">
        <thead>
          <tr><th>Article</th><th>Type</th><th>Quantité</th><th>Utilisateur</th><th>Motif</th><th>Date</th></tr>
        </thead>
        <tbody>
          <?php foreach ($mouvements as $m): ?>
          <tr>
            <td><?= htmlspecialchars($m['nom_article']) ?></td>
            <td>
              <span class="badge <?= $m['type_mouvement'] === 'entree' ? 'badge-success' : 'badge-danger' ?>">
                <?= $m['type_mouvement'] === 'entree' ? '↑ Entrée' : '↓ Sortie' ?>
              </span>
            </td>
            <td><strong><?= $m['quantite'] ?></strong></td>
            <td><?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?></td>
            <td style="font-size:13px; color:#64748b;"><?= htmlspecialchars($m['motif'] ?? '-') ?></td>
            <td style="font-size:13px;"><?= date('d/m/Y H:i', strtotime($m['date_mouvement'])) ?></td>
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
