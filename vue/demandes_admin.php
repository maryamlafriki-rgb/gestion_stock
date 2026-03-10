<?php include 'entete.php'; requireAdmin(); ?>

<?php
// Si traitement direct depuis dashboard
$traiter_id = $_GET['traiter'] ?? null;
$demande_detail = $traiter_id ? getDemande($traiter_id) : null;
?>

<?php if ($demande_detail && $demande_detail['statut'] === 'en_attente'): ?>
<!-- Modal traitement immédiat -->
<script>document.addEventListener('DOMContentLoaded', () => document.getElementById('modalTraiter').classList.add('show'));</script>
<?php endif; ?>

<!-- Modal traitement demande -->
<div class="modal-overlay" id="modalTraiter">
  <div class="modal-box" style="max-width: 520px;">
    <h3><i class='bx bx-list-check'></i> Traiter la demande</h3>
    <?php if ($demande_detail): ?>
    <div style="background: #f8fafc; border-radius: 10px; padding: 14px; margin-bottom: 16px; font-size: 14px;">
      <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
        <span style="color:#64748b;">Formateur:</span>
        <strong><?= htmlspecialchars($demande_detail['nom'] . ' ' . $demande_detail['prenom']) ?></strong>
      </div>
      <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
        <span style="color:#64748b;">Article:</span>
        <strong><?= htmlspecialchars($demande_detail['nom_article']) ?></strong>
      </div>
      <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
        <span style="color:#64748b;">Quantité demandée:</span>
        <strong><?= $demande_detail['quantite_demandee'] ?></strong>
      </div>
      <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
        <span style="color:#64748b;">Stock disponible:</span>
        <strong class="stock-qty <?= $demande_detail['stock_dispo'] < $demande_detail['quantite_demandee'] ? 'low' : 'ok' ?>">
          <?= $demande_detail['stock_dispo'] ?>
        </strong>
      </div>
      <?php if ($demande_detail['motif']): ?>
      <div style="margin-top:8px; padding-top:8px; border-top:1px solid #e2e8f0;">
        <span style="color:#64748b;">Motif:</span> <?= htmlspecialchars($demande_detail['motif']) ?>
      </div>
      <?php endif; ?>
    </div>
    <form action="../model/traiterDemande.php" method="post">
      <input type="hidden" name="id_demande" value="<?= $demande_detail['id'] ?>">
      <div class="form-group">
        <label>Commentaire (optionnel)</label>
        <textarea name="commentaire" class="form-control" placeholder="Commentaire pour le formateur..."></textarea>
      </div>
      <div class="modal-actions">
        <button type="button" onclick="document.getElementById('modalTraiter').classList.remove('show')" class="btn btn-secondary">Annuler</button>
        <?php if ($demande_detail['stock_dispo'] >= $demande_detail['quantite_demandee']): ?>
        <button type="submit" name="action" value="accepter" class="btn btn-success">
          <i class='bx bx-check'></i> Accepter & Générer PEC
        </button>
        <?php endif; ?>
        <button type="submit" name="action" value="refuser" class="btn btn-danger">
          <i class='bx bx-x'></i> Refuser
        </button>
      </div>
    </form>
    <?php endif; ?>
  </div>
</div>

<!-- Filtre statut -->
<?php
$filtre = $_GET['statut'] ?? 'all';
$toutes = getDemande();
$filtrees = $filtre === 'all' ? $toutes : array_filter($toutes, fn($d) => $d['statut'] === $filtre);
?>

<div style="display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap; align-items:center;">
  <a href="?statut=all" class="btn <?= $filtre === 'all' ? 'btn-primary' : 'btn-secondary' ?>">Toutes (<?= count($toutes) ?>)</a>
  <a href="?statut=en_attente" class="btn <?= $filtre === 'en_attente' ? 'btn-warning' : 'btn-secondary' ?>">
    En attente (<?= count(array_filter($toutes, fn($d) => $d['statut'] === 'en_attente')) ?>)
  </a>
  <a href="?statut=acceptee" class="btn <?= $filtre === 'acceptee' ? 'btn-success' : 'btn-secondary' ?>">Acceptées</a>
  <a href="?statut=refusee" class="btn <?= $filtre === 'refusee' ? 'btn-danger' : 'btn-secondary' ?>">Refusées</a>
</div>

<div class="card">
  <div class="card-header">
    <h3>Demandes des formateurs</h3>
  </div>
  <div class="card-body" style="padding: 0;">
    <?php if (empty($filtrees)): ?>
      <div class="empty-state"><i class='bx bx-inbox'></i><p>Aucune demande</p></div>
    <?php else: ?>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Formateur</th>
            <th>Article</th>
            <th>Quantité</th>
            <th>Stock dispo</th>
            <th>Date</th>
            <th>Statut</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($filtrees as $d): ?>
          <tr>
            <td style="color:#94a3b8; font-size:13px;">#<?= $d['id'] ?></td>
            <td><strong><?= htmlspecialchars($d['nom'] . ' ' . $d['prenom']) ?></strong></td>
            <td><?= htmlspecialchars($d['nom_article']) ?></td>
            <td><?= $d['quantite_demandee'] ?></td>
            <td><span class="stock-qty <?= $d['stock_dispo'] <= 0 ? 'empty' : ($d['stock_dispo'] <= 3 ? 'low' : 'ok') ?>">
              <?= $d['stock_dispo'] ?>
            </span></td>
            <td style="font-size:13px;"><?= date('d/m/Y H:i', strtotime($d['date_demande'])) ?></td>
            <td>
              <?php if ($d['statut'] === 'en_attente'): ?>
                <span class="badge badge-warning">En attente</span>
              <?php elseif ($d['statut'] === 'acceptee'): ?>
                <span class="badge badge-success">Acceptée</span>
              <?php else: ?>
                <span class="badge badge-danger">Refusée</span>
              <?php endif; ?>
            </td>
            <td style="display:flex; gap:6px; flex-wrap:wrap;">
              <?php if ($d['statut'] === 'en_attente'): ?>
                <a href="?traiter=<?= $d['id'] ?>" class="btn btn-primary btn-sm">
                  <i class='bx bx-edit'></i> Traiter
                </a>
              <?php elseif ($d['statut'] === 'acceptee'): ?>
                <?php
                global $connexion;
                $pec = $connexion->prepare("SELECT id FROM prise_en_charge WHERE id_demande=?");
                $pec->execute([$d['id']]);
                $pec_row = $pec->fetch();
                if ($pec_row): ?>
                  <a href="prise_en_charge.php?id=<?= $pec_row['id'] ?>" class="btn btn-success btn-sm" target="_blank">
                    <i class='bx bx-printer'></i> PEC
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
