<?php include 'entete.php'; requireAdmin(); ?>

<?php
$tous = getUtilisateur();
$formateurs = array_filter($tous, fn($u) => $u['role'] === 'formateur');
$en_attente = array_filter($formateurs, fn($u) => $u['statut'] === 'en_attente');
?>

<?php if (!empty($en_attente)): ?>
<div class="alert alert-warning">
  <i class='bx bx-bell'></i>
  <strong><?= count($en_attente) ?></strong> compte(s) formateur en attente de validation.
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h3>Gestion des formateurs</h3>
    <div style="display:flex; gap:8px;">
      <input type="text" id="search" class="form-control" placeholder="Rechercher..." style="width:220px; margin:0;">
    </div>
  </div>
  <div class="card-body" style="padding: 0;">
    <div class="table-wrapper">
      <table id="table">
        <thead>
          <tr>
            <th>Nom & Prénom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Inscription</th>
            <th>Statut</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($formateurs as $f): ?>
          <tr>
            <td><strong><?= htmlspecialchars($f['prenom'] . ' ' . $f['nom']) ?></strong></td>
            <td><?= htmlspecialchars($f['email']) ?></td>
            <td><?= htmlspecialchars($f['telephone'] ?? '-') ?></td>
            <td style="font-size:13px;"><?= date('d/m/Y', strtotime($f['date_inscription'])) ?></td>
            <td>
              <?php if ($f['statut'] === 'actif'): ?>
                <span class="badge badge-success">Actif</span>
              <?php elseif ($f['statut'] === 'en_attente'): ?>
                <span class="badge badge-warning">En attente</span>
              <?php else: ?>
                <span class="badge badge-danger">Inactif</span>
              <?php endif; ?>
            </td>
            <td>
              <form action="../model/activerFormateur.php" method="post" style="display:inline;">
                <input type="hidden" name="id_user" value="<?= $f['id'] ?>">
                <?php if ($f['statut'] !== 'actif'): ?>
                  <button type="submit" name="action" value="activer" class="btn btn-success btn-sm">
                    <i class='bx bx-check'></i> Activer
                  </button>
                <?php else: ?>
                  <button type="submit" name="action" value="desactiver" class="btn btn-danger btn-sm"
                    onclick="return confirm('Désactiver ce compte ?')">
                    <i class='bx bx-block'></i> Désactiver
                  </button>
                <?php endif; ?>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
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
