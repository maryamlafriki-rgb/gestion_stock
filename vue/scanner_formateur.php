<?php include 'entete.php'; requireFormateur(); ?>

<div class="scan-box">
  <h3><i class='bx bx-barcode-reader'></i> Scanner un article</h3>
  <p>Placez le curseur dans le champ ci-dessous, puis scannez le code-barres avec votre scanner USB</p>
  
  <input 
    type="text" 
    id="scanInput" 
    class="form-control scan-input" 
    placeholder="Scannez ou saisissez le code-barres..."
    autocomplete="off"
    autofocus
    style="max-width: 400px; margin: 0 auto; font-size: 18px; text-align: center;"
  >

  <div id="scanResult" style="display:none;"></div>
</div>

<!-- Articles disponibles -->
<div class="card">
  <div class="card-header">
    <h3>Tous les articles en stock</h3>
    <div style="display:flex; gap:8px; align-items:center;">
      <input type="text" id="searchInput" class="form-control" placeholder="Rechercher un article..." style="width:220px; margin:0;">
    </div>
  </div>
  <div class="card-body" style="padding: 0;">
    <div class="table-wrapper">
      <table id="articlesTable">
        <thead>
          <tr>
            <th>Code-barres</th>
            <th>Article</th>
            <th>Catégorie</th>
            <th>Stock disponible</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $articles = getArticle(); foreach ($articles as $a): ?>
          <tr>
            <td><code><?= htmlspecialchars($a['code_barre']) ?></code></td>
            <td><strong><?= htmlspecialchars($a['nom_article']) ?></strong></td>
            <td><span class="badge badge-secondary"><?= htmlspecialchars($a['libelle_categorie']) ?></span></td>
            <td>
              <span class="stock-qty <?= $a['quantite'] <= 0 ? 'empty' : ($a['quantite'] <= 3 ? 'low' : 'ok') ?>">
                <?= $a['quantite'] ?> disponible<?= $a['quantite'] > 1 ? 's' : '' ?>
              </span>
            </td>
            <td>
              <?php if ($a['quantite'] > 0): ?>
                <a href="demande_formateur.php?id_article=<?= $a['id'] ?>" class="btn btn-primary btn-sm">
                  <i class='bx bx-send'></i> Demander
                </a>
              <?php else: ?>
                <span class="badge badge-danger">Rupture</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
const scanInput = document.getElementById('scanInput');
const scanResult = document.getElementById('scanResult');

// Auto-focus on scan field
scanInput.focus();

let scanTimeout;
scanInput.addEventListener('input', function() {
  clearTimeout(scanTimeout);
  const code = this.value.trim();
  if (code.length < 3) {
    scanResult.style.display = 'none';
    return;
  }
  // Scanner USB envoie souvent Enter automatiquement
  scanTimeout = setTimeout(() => performScan(code), 500);
});

scanInput.addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    performScan(this.value.trim());
  }
});

function performScan(code) {
  if (!code) return;
  
  fetch('../model/scanArticle.php?code=' + encodeURIComponent(code))
    .then(r => r.json())
    .then(data => {
      scanResult.style.display = 'block';
      if (data.success) {
        const a = data.article;
        const qtyClass = a.quantite <= 0 ? 'qty-low' : (a.quantite <= 3 ? 'qty-low' : 'qty-ok');
        const qtyText = a.quantite <= 0 ? '❌ Rupture de stock' : '✅ ' + a.quantite + ' disponible(s)';
        
        scanResult.innerHTML = `
          <div class="scan-result">
            <div class="article-name">✅ ${escHtml(a.nom_article)}</div>
            <div class="article-info">
              <span class="info-tag">📦 ${escHtml(a.libelle_categorie)}</span>
              <span class="info-tag">🔖 ${escHtml(a.code_barre)}</span>
              <span class="info-tag ${qtyClass}">${qtyText}</span>
            </div>
            ${a.description ? `<p style="margin-top:10px; color:#64748b; font-size:13px;">${escHtml(a.description)}</p>` : ''}
            <div style="margin-top:16px; display:flex; gap:10px; flex-wrap:wrap;">
              ${a.quantite > 0 ? `<a href="demande_formateur.php?id_article=${a.id}" class="btn btn-success"><i class='bx bx-send'></i> Faire une demande</a>` : '<span class="badge badge-danger" style="font-size:14px;">Stock épuisé - Demande impossible</span>'}
              <button onclick="clearScan()" class="btn btn-secondary">Scanner un autre</button>
            </div>
          </div>
        `;
      } else {
        scanResult.innerHTML = `
          <div class="scan-result not-found">
            <i class='bx bx-error' style="font-size:32px; margin-bottom:8px;"></i>
            <p><strong>Article non trouvé</strong></p>
            <p style="font-size:13px; margin-top:4px;">Code: ${escHtml(code)}</p>
            <button onclick="clearScan()" class="btn btn-secondary" style="margin-top:12px;">Réessayer</button>
          </div>
        `;
      }
    })
    .catch(() => {
      scanResult.style.display = 'block';
      scanResult.innerHTML = '<div class="alert alert-danger">Erreur de connexion au serveur</div>';
    });
}

function clearScan() {
  scanInput.value = '';
  scanResult.style.display = 'none';
  scanInput.focus();
}

function escHtml(str) {
  const div = document.createElement('div');
  div.appendChild(document.createTextNode(str));
  return div.innerHTML;
}

// Recherche en temps réel dans le tableau
document.getElementById('searchInput').addEventListener('input', function() {
  const q = this.value.toLowerCase();
  document.querySelectorAll('#articlesTable tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});
</script>

<?php include 'pied.php'; ?>
