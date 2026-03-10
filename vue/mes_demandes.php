<?php include 'entete.php'; requireFormateur(); ?>

<?php $demandes = getDemandesFormateur($user['id']); ?>

<div style="margin-bottom:16px;">
  <a href="demande_formateur.php" class="btn btn-primary"><i class='bx bx-plus'></i> Nouvelle demande</a>
</div>

<div class="card">
  <div class="card-header">
    <h3>Mes demandes</h3>
  </div>
  <div class="card-body" style="padding: 0;">
    <?php if (empty($demandes)): ?>
      <div class="empty-state"><i class='bx bx-send'></i><p>Aucune demande</p></div>
    <?php else: ?>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr><th>Article</th><th>Quantité</th><th>Date</th><th>Statut</th><th>Commentaire admin</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php foreach ($demandes as $d): ?>
          <tr>
            <td><strong><?= htmlspecialchars($d['nom_article']) ?></strong></td>
            <td><?= $d['quantite_demandee'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($d['date_demande'])) ?></td>
            <td>
              <?php if ($d['statut'] === 'en_attente'): ?>
                <span class="badge badge-warning">En attente</span>
              <?php elseif ($d['statut'] === 'acceptee'): ?>
                <span class="badge badge-success">Acceptée</span>
              <?php else: ?>
                <span class="badge badge-danger">Refusée</span>
              <?php endif; ?>
            </td>
            <td style="font-size:13px; color:#64748b;"><?= htmlspecialchars($d['commentaire_admin'] ?? '-') ?></td>
            <td>
              <?php if ($d['statut'] === 'acceptee'): ?>
                <?php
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
