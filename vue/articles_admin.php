<?php include 'entete.php'; requireAdmin(); ?>

<?php
$edit_id = $_GET['edit'] ?? null;
$edit_article = $edit_id ? getArticle($edit_id) : null;
?>

<!-- ======================================================
     MODAL : Ajout / Modification article
     ====================================================== -->
<div class="modal-overlay <?= ($edit_article || isset($_GET['add'])) ? 'show' : '' ?>" id="modalArticle">
  <div class="modal-box" style="max-width: 540px;">
    <h3><?= $edit_article ? '<i class=\'bx bx-edit\'></i> Modifier l\'article' : '<i class=\'bx bx-plus\'></i> Ajouter un article' ?></h3>
    <form action="<?= $edit_article ? '../model/modifArticle.php' : '../model/ajoutArticle.php' ?>" method="post" enctype="multipart/form-data">
      <?php if ($edit_article): ?>
        <input type="hidden" name="id" value="<?= $edit_article['id'] ?>">
        <div style="background:#f0f9ff; border-radius:8px; padding:10px 14px; margin-bottom:14px; font-size:13px; color:#0369a1;">
          <i class='bx bx-barcode'></i> Code-barres : <strong><?= htmlspecialchars($edit_article['code_barre']) ?></strong>
        </div>
      <?php else: ?>
        <div class="form-group">
          <label>Code-barres <span style="color:red">*</span></label>
          <input type="text" name="code_barre" class="form-control scan-input"
            placeholder="Scanner ou saisir le code-barres" required autofocus>
        </div>
      <?php endif; ?>

      <div class="form-row">
        <div class="form-group">
          <label>Nom de l'article <span style="color:red">*</span></label>
          <input type="text" name="nom_article" class="form-control"
            value="<?= $edit_article ? htmlspecialchars($edit_article['nom_article']) : '' ?>" required>
        </div>
        <div class="form-group">
          <label>Catégorie <span style="color:red">*</span></label>
          <select name="id_categorie" class="form-control" required>
            <option value="">-- Catégorie --</option>
            <?php foreach (getCategorie() as $c): ?>
              <option value="<?= $c['id'] ?>" <?= ($edit_article && $edit_article['id_categorie'] == $c['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['libelle_categorie']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <?php if (!$edit_article): ?>
      <div class="form-group">
        <label>Quantité initiale <span style="color:red">*</span></label>
        <input type="number" name="quantite" class="form-control" placeholder="0" min="0" required>
      </div>
      <?php endif; ?>

      <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control"><?= $edit_article ? htmlspecialchars($edit_article['description'] ?? '') : '' ?></textarea>
      </div>

      <?php if (!$edit_article): ?>
      <div class="form-group">
        <label>Image (optionnel)</label>
        <input type="file" name="images" class="form-control" accept="image/*">
      </div>
      <?php endif; ?>

      <div class="modal-actions">
        <a href="articles_admin.php" class="btn btn-secondary">Annuler</a>
        <button type="submit" class="btn btn-primary">
          <i class='bx bx-save'></i> <?= $edit_article ? 'Enregistrer' : 'Ajouter' ?>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ======================================================
     MODAL : Mouvement stock (Entrée OU Sortie)
     ====================================================== -->
<div class="modal-overlay" id="modalMouvement">
  <div class="modal-box" style="max-width: 460px;">
    <h3 id="mvtTitle"><i class='bx bx-transfer'></i> Mouvement de stock</h3>

    <!-- Tabs Entrée / Sortie -->
    <div style="display:flex; background:#f1f5f9; border-radius:10px; padding:4px; margin-bottom:20px; gap:4px;">
      <button type="button" id="tabEntree"
        onclick="setTypeMvt('entree')"
        style="flex:1; padding:8px; border:none; border-radius:8px; cursor:pointer; font-size:14px; font-weight:600;
               background:#10b981; color:white; transition:all .2s;">
        ↑ Entrée
      </button>
      <button type="button" id="tabSortie"
        onclick="setTypeMvt('sortie')"
        style="flex:1; padding:8px; border:none; border-radius:8px; cursor:pointer; font-size:14px; font-weight:600;
               background:transparent; color:#64748b; transition:all .2s;">
        ↓ Sortie
      </button>
    </div>

    <form action="../model/mouvementStock.php" method="post">
      <input type="hidden" name="id_article"       id="mvt_id_article">
      <input type="hidden" name="type_mouvement"   id="mvt_type" value="entree">

      <div class="form-group">
        <label>Article</label>
        <input type="text" id="mvt_nom_article" class="form-control" readonly style="background:#f8fafc;">
      </div>

      <!-- Info stock actuel -->
      <div id="mvtStockInfo" style="background:#f0fdf4; border:1.5px solid #86efac; border-radius:8px;
           padding:10px 14px; margin-bottom:14px; font-size:13px; color:#166534; display:none;">
        <i class='bx bx-info-circle'></i>
        Stock actuel : <strong id="mvtStockActuel">-</strong> unité(s)
      </div>

      <div class="form-group">
        <label id="mvtQtyLabel">Quantité à ajouter <span style="color:red">*</span></label>
        <input type="number" name="quantite" id="mvt_quantite" class="form-control"
          min="1" required placeholder="Ex: 5" oninput="checkMvtQty()">
        <span id="mvtQtyErr" style="color:#dc2626; font-size:12px; display:none;"></span>
      </div>

      <div class="form-group">
        <label>Motif</label>
        <input type="text" name="motif" id="mvt_motif" class="form-control"
          placeholder="Livraison, réapprovisionnement, perte...">
      </div>

      <div class="modal-actions">
        <button type="button" onclick="closeModal('modalMouvement')" class="btn btn-secondary">Annuler</button>
        <button type="submit" id="mvtSubmitBtn" class="btn btn-success">
          <i class='bx bx-check'></i> <span id="mvtSubmitLabel">Confirmer entrée</span>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ======================================================
     MODAL : Confirmer suppression
     ====================================================== -->
<div class="modal-overlay" id="modalSupprimer">
  <div class="modal-box" style="max-width: 420px; text-align:center;">
    <div style="font-size:52px; margin-bottom:12px;">🗑️</div>
    <h3 style="margin-bottom:8px;">Supprimer l'article ?</h3>
    <p style="color:#64748b; font-size:14px; margin-bottom:20px;">
      Cette action est <strong>irréversible</strong>.<br>
      Article : <strong id="supprNom"></strong>
    </p>
    <form action="../model/supprimerArticle.php" method="post">
      <input type="hidden" name="id" id="supprId">
      <div class="modal-actions" style="justify-content:center;">
        <button type="button" onclick="closeModal('modalSupprimer')" class="btn btn-secondary">Annuler</button>
        <button type="submit" class="btn btn-danger">
          <i class='bx bx-trash'></i> Supprimer définitivement
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ======================================================
     BARRE ACTIONS + RECHERCHE
     ====================================================== -->
<div style="display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap; align-items:center;">
  <a href="?add=1" class="btn btn-primary"><i class='bx bx-plus'></i> Ajouter un article</a>
  <input type="text" id="searchArt" class="form-control" placeholder="Rechercher article, code-barres..."
    style="width:260px; margin:0;">
</div>

<!-- ======================================================
     TABLEAU ARTICLES
     ====================================================== -->
<div class="card">
  <div class="card-header">
    <h3>Tous les articles</h3>
    <span style="color:#64748b; font-size:14px;"><?= count(getArticle()) ?> articles</span>
  </div>
  <div class="card-body" style="padding: 0;">
    <div class="table-wrapper">
      <table id="artTable">
        <thead>
          <tr>
            <th>Code-barres</th>
            <th>Désignation</th>
            <th>Catégorie</th>
            <th>Stock</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (getArticle() as $a): ?>
          <tr>
            <td>
              <code style="font-size:12px; background:#f1f5f9; padding:3px 7px; border-radius:5px;">
                <?= htmlspecialchars($a['code_barre']) ?>
              </code>
            </td>
            <td>
              <strong><?= htmlspecialchars($a['nom_article']) ?></strong>
              <?php if ($a['description']): ?>
                <div style="font-size:12px; color:#94a3b8; margin-top:2px;">
                  <?= htmlspecialchars(substr($a['description'], 0, 55)) ?>
                </div>
              <?php endif; ?>
            </td>
            <td>
              <span class="badge badge-secondary"><?= htmlspecialchars($a['libelle_categorie']) ?></span>
            </td>
            <td>
              <span class="stock-qty <?= $a['quantite'] <= 0 ? 'empty' : ($a['quantite'] <= 3 ? 'low' : 'ok') ?>">
                <?= $a['quantite'] ?>
              </span>
            </td>
            <td style="display:flex; gap:6px; flex-wrap:wrap; align-items:center;">

              <!-- Bouton Mouvement (Entrée / Sortie) -->
              <button
                onclick="ouvrirMouvement(<?= $a['id'] ?>, '<?= htmlspecialchars(addslashes($a['nom_article'])) ?>', <?= $a['quantite'] ?>)"
                class="btn btn-success btn-sm" title="Entrée / Sortie stock">
                <i class='bx bx-transfer'></i> Stock
              </button>

              <!-- Bouton Modifier -->
              <a href="?edit=<?= $a['id'] ?>" class="btn btn-secondary btn-sm" title="Modifier">
                <i class='bx bx-edit'></i>
              </a>

              <!-- Bouton Supprimer -->
              <button
                onclick="ouvrirSupprimer(<?= $a['id'] ?>, '<?= htmlspecialchars(addslashes($a['nom_article'])) ?>')"
                class="btn btn-danger btn-sm" title="Supprimer">
                <i class='bx bx-trash'></i>
              </button>

            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ======================================================
     JAVASCRIPT
     ====================================================== -->
<script>
/* ---------- Mouvement stock ---------- */
let currentStockQty = 0;

function ouvrirMouvement(id, nom, qtyActuel) {
  currentStockQty = qtyActuel;
  document.getElementById('mvt_id_article').value  = id;
  document.getElementById('mvt_nom_article').value  = nom;
  document.getElementById('mvt_quantite').value     = '';
  document.getElementById('mvt_motif').value        = '';
  document.getElementById('mvtStockActuel').textContent = qtyActuel;
  document.getElementById('mvtStockInfo').style.display = 'block';
  document.getElementById('mvtQtyErr').style.display    = 'none';
  setTypeMvt('entree');
  document.getElementById('modalMouvement').classList.add('show');
}

function setTypeMvt(type) {
  document.getElementById('mvt_type').value = type;

  const tabE = document.getElementById('tabEntree');
  const tabS = document.getElementById('tabSortie');
  const submitBtn   = document.getElementById('mvtSubmitBtn');
  const submitLabel = document.getElementById('mvtSubmitLabel');
  const qtyLabel    = document.getElementById('mvtQtyLabel');
  const infoBox     = document.getElementById('mvtStockInfo');

  if (type === 'entree') {
    tabE.style.background = '#10b981'; tabE.style.color = 'white';
    tabS.style.background = 'transparent'; tabS.style.color = '#64748b';
    submitBtn.className   = 'btn btn-success';
    submitLabel.textContent = 'Confirmer entrée';
    qtyLabel.innerHTML    = 'Quantité à ajouter <span style="color:red">*</span>';
    infoBox.style.background = '#f0fdf4';
    infoBox.style.borderColor = '#86efac';
    infoBox.style.color = '#166534';
  } else {
    tabS.style.background = '#ef4444'; tabS.style.color = 'white';
    tabE.style.background = 'transparent'; tabE.style.color = '#64748b';
    submitBtn.className   = 'btn btn-danger';
    submitLabel.textContent = 'Confirmer sortie';
    qtyLabel.innerHTML    = 'Quantité à retirer <span style="color:red">*</span>';
    infoBox.style.background = '#fff7ed';
    infoBox.style.borderColor = '#fdba74';
    infoBox.style.color = '#9a3412';
  }
  checkMvtQty();
}

function checkMvtQty() {
  const type = document.getElementById('mvt_type').value;
  const val  = parseInt(document.getElementById('mvt_quantite').value);
  const err  = document.getElementById('mvtQtyErr');
  const btn  = document.getElementById('mvtSubmitBtn');

  if (isNaN(val) || val <= 0) {
    err.style.display = 'none';
    btn.disabled = false;
    return;
  }

  if (type === 'sortie' && val > currentStockQty) {
    err.textContent = '⚠️ Quantité supérieure au stock disponible (' + currentStockQty + ')';
    err.style.display = 'block';
    btn.disabled = true;
  } else {
    err.style.display = 'none';
    btn.disabled = false;
  }
}

/* ---------- Suppression article ---------- */
function ouvrirSupprimer(id, nom) {
  document.getElementById('supprId').value = id;
  document.getElementById('supprNom').textContent = nom;
  document.getElementById('modalSupprimer').classList.add('show');
}

/* ---------- Fermer modals ---------- */
function closeModal(id) {
  document.getElementById(id).classList.remove('show');
}
document.querySelectorAll('.modal-overlay').forEach(m => {
  m.addEventListener('click', e => { if (e.target === m) m.classList.remove('show'); });
});

/* ---------- Recherche ---------- */
document.getElementById('searchArt').addEventListener('input', function() {
  const q = this.value.toLowerCase();
  document.querySelectorAll('#artTable tbody tr').forEach(r => {
    r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});
</script>

<?php include 'pied.php'; ?>