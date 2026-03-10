<?php include 'entete.php'; requireAdmin(); ?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon blue"><i class='bx bx-box'></i></div>
    <div class="stat-info">
      <div class="stat-label">Total articles</div>
      <div class="stat-value"><?= statTotalArticles() ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green"><i class='bx bx-group'></i></div>
    <div class="stat-info">
      <div class="stat-label">Formateurs actifs</div>
      <div class="stat-value"><?= statTotalFormateurs() ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon orange"><i class='bx bx-time'></i></div>
    <div class="stat-info">
      <div class="stat-label">Demandes en attente</div>
      <div class="stat-value"><?= countDemandesEnAttente() ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon purple"><i class='bx bx-receipt'></i></div>
    <div class="stat-info">
      <div class="stat-label">Prises en charge (mois)</div>
      <div class="stat-value"><?= statPrisesEnChargeMois() ?></div>
    </div>
  </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap: 24px; flex-wrap: wrap;">

  <!-- Demandes en attente -->
  <div class="card" style="grid-column: 1 / -1;">
    <div class="card-header">
      <h3><i class='bx bx-list-check'></i> Demandes en attente de validation</h3>
      <a href="demandes_admin.php" class="btn btn-outline btn-sm">Voir toutes</a>
    </div>
    <div class="card-body" style="padding: 0;">
      <?php $demandes = getDemandesEnAttente(); ?>
      <?php if (empty($demandes)): ?>
        <div class="empty-state"><i class='bx bx-check-circle'></i><p>Aucune demande en attente</p></div>
      <?php else: ?>
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Formateur</th>
              <th>Article</th>
              <th>Quantité</th>
              <th>Stock dispo</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (array_slice($demandes, 0, 5) as $d): ?>
            <tr>
              <td><strong><?= htmlspecialchars($d['nom'] . ' ' . $d['prenom']) ?></strong></td>
              <td><?= htmlspecialchars($d['nom_article']) ?></td>
              <td><?= $d['quantite_demandee'] ?></td>
              <td>
                <span class="stock-qty <?= $d['stock_dispo'] <= 0 ? 'empty' : ($d['stock_dispo'] <= 3 ? 'low' : 'ok') ?>">
                  <?= $d['stock_dispo'] ?>
                </span>
              </td>
              <td><?= date('d/m/Y H:i', strtotime($d['date_demande'])) ?></td>
              <td>
                <a href="demandes_admin.php?traiter=<?= $d['id'] ?>" class="btn btn-primary btn-sm">
                  <i class='bx bx-check'></i> Traiter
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

  <!-- Stock faible -->
  <div class="card">
    <div class="card-header">
      <h3><i class='bx bx-error'></i> Articles stock faible</h3>
    </div>
    <div class="card-body" style="padding: 0;">
      <?php $faibles = getArticlesStockFaible(3); ?>
      <?php if (empty($faibles)): ?>
        <div class="empty-state"><i class='bx bx-check'></i><p>Tous les stocks sont OK</p></div>
      <?php else: ?>
      <div class="table-wrapper">
        <table>
          <thead><tr><th>Article</th><th>Catégorie</th><th>Quantité</th></tr></thead>
          <tbody>
            <?php foreach ($faibles as $a): ?>
            <tr>
              <td><?= htmlspecialchars($a['nom_article']) ?></td>
              <td><span class="badge badge-secondary"><?= htmlspecialchars($a['libelle_categorie']) ?></span></td>
              <td><span class="stock-qty <?= $a['quantite'] <= 0 ? 'empty' : 'low' ?>"><?= $a['quantite'] ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Derniers mouvements -->
  <div class="card">
    <div class="card-header">
      <h3><i class='bx bx-transfer'></i> Derniers mouvements</h3>
      <a href="mouvements_admin.php" class="btn btn-outline btn-sm">Voir tout</a>
    </div>
    <div class="card-body" style="padding: 0;">
      <?php $mvts = getMouvements(8); ?>
      <?php if (empty($mvts)): ?>
        <div class="empty-state"><i class='bx bx-transfer'></i><p>Aucun mouvement</p></div>
      <?php else: ?>
      <div class="table-wrapper">
        <table>
          <thead><tr><th>Article</th><th>Type</th><th>Qté</th><th>Date</th></tr></thead>
          <tbody>
            <?php foreach ($mvts as $m): ?>
            <tr>
              <td><?= htmlspecialchars($m['nom_article']) ?></td>
              <td>
                <span class="badge <?= $m['type_mouvement'] === 'entree' ? 'badge-success' : 'badge-danger' ?>">
                  <?= $m['type_mouvement'] === 'entree' ? '↑ Entrée' : '↓ Sortie' ?>
                </span>
              </td>
              <td><?= $m['quantite'] ?></td>
              <td style="font-size:12px; color:var(--text-light)"><?= date('d/m H:i', strtotime($m['date_mouvement'])) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>

</div>

<?php include 'pied.php'; ?>
