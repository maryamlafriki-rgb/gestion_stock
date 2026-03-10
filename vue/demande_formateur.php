<?php include 'entete.php'; requireFormateur(); ?>

<?php
$articles = getArticle();
$preselected = $_GET['id_article'] ?? null;
?>

<div style="display: grid; grid-template-columns: 380px 1fr; gap: 24px; align-items: start;">

  <!-- Formulaire de demande -->
  <div class="card">
    <div class="card-header">
      <h3><i class='bx bx-send'></i> Nouvelle demande</h3>
    </div>
    <div class="card-body">
      <form action="../model/ajoutDemande.php" method="post" id="demandeForm">
        <div class="form-group">
          <label>Article <span style="color:red">*</span></label>
          <select name="id_article" id="id_article" class="form-control" required onchange="updateArticleInfo()">
            <option value="">-- Sélectionner un article --</option>
            <?php foreach ($articles as $a): ?>
              <option value="<?= $a['id'] ?>"
                data-qty="<?= $a['quantite'] ?>"
                data-cat="<?= htmlspecialchars($a['libelle_categorie']) ?>"
                <?= $preselected == $a['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($a['nom_article']) ?> 
                (<?= $a['quantite'] ?> dispo)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div id="articleInfoBox" style="display:none; background:#f0f9ff; border-radius:10px; padding:12px; margin-bottom:16px; border: 1.5px solid #bae6fd;">
          <div style="font-size:13px; color:#0369a1;">
            <i class='bx bx-info-circle'></i>
            Stock disponible: <strong id="stockDispo">-</strong> unité(s)
            <span id="stockWarning" style="display:none; color:#dc2626; font-weight:600;"> ⚠️ Stock faible !</span>
          </div>
        </div>

        <div class="form-group">
          <label>Quantité souhaitée <span style="color:red">*</span></label>
          <input type="number" name="quantite_demandee" id="quantite_demandee" class="form-control" 
            placeholder="Ex: 2" min="1" required oninput="checkQty()">
          <span id="qtyError" style="color: #dc2626; font-size: 12px; display:none;"></span>
        </div>

        <div class="form-group">
          <label>Motif / Justification</label>
          <textarea name="motif" class="form-control" placeholder="Pour quelle formation, quel usage... (optionnel)"></textarea>
        </div>

        <button type="submit" class="btn btn-primary" id="submitBtn" style="width:100%; justify-content:center;">
          <i class='bx bx-send'></i> Envoyer la demande au chef de pôle
        </button>
      </form>
    </div>
  </div>

  <!-- Liste des articles -->
  <div class="card">
    <div class="card-header">
      <h3>Articles disponibles</h3>
      <input type="text" id="searchArt" class="form-control" placeholder="Rechercher..." style="width:200px; margin:0;">
    </div>
    <div class="card-body" style="padding: 0;">
      <div class="table-wrapper">
        <table id="artTable">
          <thead>
            <tr>
              <th>Code-barres</th>
              <th>Article</th>
              <th>Catégorie</th>
              <th>Stock</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($articles as $a): ?>
            <tr>
              <td><code style="font-size:12px;"><?= htmlspecialchars($a['code_barre']) ?></code></td>
              <td><?= htmlspecialchars($a['nom_article']) ?></td>
              <td><span class="badge badge-secondary"><?= htmlspecialchars($a['libelle_categorie']) ?></span></td>
              <td>
                <span class="stock-qty <?= $a['quantite'] <= 0 ? 'empty' : ($a['quantite'] <= 3 ? 'low' : 'ok') ?>">
                  <?= $a['quantite'] ?>
                </span>
              </td>
              <td>
                <button onclick="selectArticle(<?= $a['id'] ?>)" class="btn btn-outline btn-sm">
                  Sélectionner
                </button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<script>
function updateArticleInfo() {
  const sel = document.getElementById('id_article');
  const opt = sel.options[sel.selectedIndex];
  const box = document.getElementById('articleInfoBox');
  
  if (!sel.value) { box.style.display = 'none'; return; }
  
  const qty = parseInt(opt.getAttribute('data-qty'));
  document.getElementById('stockDispo').textContent = qty;
  document.getElementById('stockWarning').style.display = qty <= 3 ? 'inline' : 'none';
  box.style.display = 'block';
  
  document.getElementById('quantite_demandee').max = qty;
  checkQty();
}

function checkQty() {
  const sel = document.getElementById('id_article');
  const opt = sel.options[sel.selectedIndex];
  const qtyInput = document.getElementById('quantite_demandee');
  const errSpan = document.getElementById('qtyError');
  const btn = document.getElementById('submitBtn');
  
  if (!sel.value || !qtyInput.value) return;
  
  const max = parseInt(opt.getAttribute('data-qty'));
  const val = parseInt(qtyInput.value);
  
  if (val > max) {
    errSpan.textContent = '⚠️ Quantité supérieure au stock disponible (' + max + ')';
    errSpan.style.display = 'block';
    btn.disabled = true;
  } else if (val <= 0) {
    errSpan.textContent = '⚠️ La quantité doit être supérieure à 0';
    errSpan.style.display = 'block';
    btn.disabled = true;
  } else {
    errSpan.style.display = 'none';
    btn.disabled = false;
  }
}

function selectArticle(id) {
  const sel = document.getElementById('id_article');
  sel.value = id;
  updateArticleInfo();
  sel.scrollIntoView({ behavior: 'smooth' });
}

// Init si preselected
document.addEventListener('DOMContentLoaded', updateArticleInfo);

// Recherche
document.getElementById('searchArt').addEventListener('input', function() {
  const q = this.value.toLowerCase();
  document.querySelectorAll('#artTable tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});
</script>

<?php include 'pied.php'; ?>
