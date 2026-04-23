<?php
include 'entete.php';
include '../model/devisFunctions.php';

$devisList = getDevis();
$nbDevis = count($devisList);
$enAttente = count(array_filter($devisList, fn($d) => $d['statut'] == 'en_attente'));
$acceptes = count(array_filter($devisList, fn($d) => $d['statut'] == 'accepte' || $d['statut'] == 'converti'));
$refuses = count(array_filter($devisList, fn($d) => $d['statut'] == 'refuse'));

$articles = getArticle();
$clients = getClient();
?>

<div class="home-content">

    <div class="page-header">
        <div>
            <h1>Devis & Propositions</h1>
            <p>Créez et gérez vos devis commerciaux</p>
        </div>
    </div>

    <!-- KPI Row -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">
        <div class="card" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none; box-shadow: 0 8px 24px rgba(99,102,241,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Total Devis</div>
                <div style="font-size: 30px; font-weight: 800;"><?= $nbDevis ?></div>
            </div>
            <i class='bx bx-file' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border: none; box-shadow: 0 8px 24px rgba(245,158,11,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">En Attente</div>
                <div style="font-size: 30px; font-weight: 800;"><?= $enAttente ?></div>
            </div>
            <i class='bx bx-time' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; box-shadow: 0 8px 24px rgba(16,185,129,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Acceptés</div>
                <div style="font-size: 30px; font-weight: 800;"><?= $acceptes ?></div>
            </div>
            <i class='bx bx-check-circle' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; box-shadow: 0 8px 24px rgba(239,68,68,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Refusés</div>
                <div style="font-size: 30px; font-weight: 800;"><?= $refuses ?></div>
            </div>
            <i class='bx bx-x-circle' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
    </div>

    <!-- Main Grid -->
    <div style="display: grid; grid-template-columns: 400px 1fr; gap: 20px; align-items: start;">

        <!-- Form Card -->
        <div class="card animate-slide-up" style="position: sticky; top: 88px;">
            <div class="card-header" style="background: linear-gradient(135deg, #6366f1, #4f46e5); border-radius: 20px 20px 0 0;">
                <div class="title" style="color: white;">
                    <i class='bx bx-file-blank'></i> Nouveau Devis
                </div>
            </div>
            <div class="card-body" style="padding: 20px;">
                <form id="devisForm">
                    <div class="form-row" style="margin-bottom: 14px;">
                        <div class="form-group">
                            <label for="id_client"><i class='bx bx-user' style="color: var(--primary); margin-right: 4px;"></i>Client *</label>
                            <select name="id_client" id="id_client" required>
                                <option value="">— Choisir un client —</option>
                                <?php foreach ($clients as $client): ?>
                                    <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['nom'] . ' ' . $client['prenom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="validite"><i class='bx bx-calendar' style="color: var(--primary); margin-right: 4px;"></i>Validité (jours)</label>
                            <input type="number" name="validite" id="validite" value="30" min="1">
                        </div>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <label style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                            <span><i class='bx bx-list-ul' style="color: var(--primary); margin-right: 4px;"></i>Articles *</span>
                            <button type="button" onclick="addArticle()" class="btn-sm btn-secondary" style="display: inline-flex; align-items: center; gap: 4px;">
                                <i class='bx bx-plus'></i> Ajouter
                            </button>
                        </label>
                        <div id="articlesContainer">
                            <div class="article-row" style="display: grid; grid-template-columns: 1fr 80px 100px auto; gap: 8px; margin-bottom: 8px; align-items: center;">
                                <select name="articles[0][id_article]" required onchange="updatePrix(this)" style="margin: 0;">
                                    <option value="">— Article —</option>
                                    <?php foreach ($articles as $article): ?>
                                        <option value="<?= $article['id'] ?>" data-prix="<?= $article['prix_unitaire'] ?>"><?= htmlspecialchars($article['nom_article']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="number" name="articles[0][quantite]" placeholder="Qté" min="1" required style="margin: 0;" oninput="recalcTotal()">
                                <input type="number" name="articles[0][prix_unitaire]" placeholder="Prix" readonly style="margin: 0; background: var(--bg-2); font-weight: 600; color: var(--success);">
                                <button type="button" onclick="removeArticle(this)" class="btn-sm btn-danger" style="display: inline-flex; align-items: center; padding: 8px; min-width: 34px; justify-content: center;">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Total -->
                    <div style="background: linear-gradient(135deg, var(--bg), var(--bg-2)); border-radius: var(--radius); padding: 14px; margin-bottom: 16px; border: 1px solid var(--border-light);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 14px; color: var(--gray); font-weight: 600;">Total estimé</span>
                            <span id="totalDevis" style="font-size: 20px; font-weight: 800; color: var(--success);">0 F</span>
                        </div>
                    </div>

                    <button type="submit" style="width: 100%; justify-content: center; padding: 13px; font-size: 15px;">
                        <i class='bx bx-file-blank'></i> Créer le Devis
                    </button>
                </form>
            </div>
        </div>

        <!-- Devis Table -->
        <div class="card animate-slide-up" style="animation-delay: 0.1s;">
            <div class="card-header">
                <div class="title"><i class='bx bx-list-ul'></i> Liste des Devis</div>
                <span class="badge badge-primary"><?= $nbDevis ?> devis</span>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="mtable" style="border-radius: 0;">
                        <thead>
                            <tr>
                                <th>N° Devis</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Validité</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($devisList)): ?>
                            <?php foreach ($devisList as $dev): ?>
                            <tr>
                                <td>
                                    <span style="font-family: monospace; font-weight: 700; color: var(--primary); font-size: 14px;">
                                        #<?= str_pad($dev['id'], 6, '0', STR_PAD_LEFT) ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <div style="width: 30px; height: 30px; background: linear-gradient(135deg, #e0e7ff, #c7d2fe); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; color: var(--primary); flex-shrink: 0;">
                                            <?= strtoupper(substr($dev['nom'], 0, 1)) ?>
                                        </div>
                                        <strong style="font-size: 13px;"><?= htmlspecialchars($dev['nom'] . ' ' . $dev['prenom']) ?></strong>
                                    </div>
                                </td>
                                <td style="font-size: 13px;"><?= date('d/m/Y', strtotime($dev['date_creation'])) ?></td>
                                <td>
                                    <span class="badge badge-info"><?= $dev['validite'] ?> jours</span>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $dev['statut'] ?>">
                                        <?php
                                        $icons = ['en_attente' => 'bx-time', 'accepte' => 'bx-check-circle', 'converti' => 'bx-check-double', 'refuse' => 'bx-x-circle'];
                                        $labels = ['en_attente' => 'En attente', 'accepte' => 'Accepté', 'converti' => 'Converti', 'refuse' => 'Refusé'];
                                        ?>
                                        <i class='bx <?= $icons[$dev['statut']] ?? 'bx-info-circle' ?>'></i>
                                        <?= $labels[$dev['statut']] ?? ucfirst($dev['statut']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-sm" style="background: linear-gradient(135deg, #3b82f6, #2563eb); display: inline-flex; align-items: center; gap: 4px;" title="Voir le devis">
                                            <i class='bx bx-show'></i>
                                        </button>
                                        <?php if ($dev['statut'] == 'en_attente'): ?>
                                        <button class="btn-sm btn-success" onclick="convertToFacture(<?= $dev['id'] ?>)" style="display: inline-flex; align-items: center; gap: 4px;" title="Convertir en facture">
                                            <i class='bx bx-transfer'></i>
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class='bx bx-file'></i>
                                        <p>Aucun devis créé</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
</section>

<?php include 'pied.php'; ?>
<div id="toastContainer" class="toast-container"></div>
<div id="loadingOverlay" class="loading-overlay hidden"><div class="loading-spinner"></div></div>

<script>
const articlesData = <?php
    $artData = [];
    foreach ($articles as $a) {
        $artData[] = ['id' => $a['id'], 'nom' => $a['nom_article'], 'prix' => $a['prix_unitaire']];
    }
    echo json_encode($artData);
?>;

let articleIndex = 1;

function addArticle() {
    const container = document.getElementById('articlesContainer');
    const row = document.createElement('div');
    row.className = 'article-row';
    row.style.cssText = 'display: grid; grid-template-columns: 1fr 80px 100px auto; gap: 8px; margin-bottom: 8px; align-items: center;';

    const options = articlesData.map(a => `<option value="${a.id}" data-prix="${a.prix}">${a.nom}</option>`).join('');
    row.innerHTML = `
        <select name="articles[${articleIndex}][id_article]" required onchange="updatePrix(this)" style="margin:0;">
            <option value="">— Article —</option>${options}
        </select>
        <input type="number" name="articles[${articleIndex}][quantite]" placeholder="Qté" min="1" required style="margin:0;" oninput="recalcTotal()">
        <input type="number" name="articles[${articleIndex}][prix_unitaire]" placeholder="Prix" readonly style="margin:0;background:var(--bg-2);font-weight:600;color:var(--success);">
        <button type="button" onclick="removeArticle(this)" class="btn-sm btn-danger" style="display:inline-flex;align-items:center;padding:8px;min-width:34px;justify-content:center;">
            <i class='bx bx-trash'></i>
        </button>
    `;
    container.appendChild(row);
    articleIndex++;
}

function removeArticle(btn) {
    btn.closest('.article-row').remove();
    recalcTotal();
}

function updatePrix(select) {
    const prix = select.options[select.selectedIndex]?.dataset.prix || 0;
    const row = select.closest('.article-row');
    const prixInput = row.querySelector('input[name*="prix_unitaire"]');
    if (prixInput) { prixInput.value = prix; recalcTotal(); }
}

function recalcTotal() {
    let total = 0;
    document.querySelectorAll('.article-row').forEach(row => {
        const qte = parseFloat(row.querySelector('input[name*="quantite"]')?.value || 0);
        const prix = parseFloat(row.querySelector('input[name*="prix_unitaire"]')?.value || 0);
        total += qte * prix;
    });
    document.getElementById('totalDevis').textContent = total.toLocaleString('fr-FR') + ' F';
}

function convertToFacture(id) {
    if (confirm('Convertir ce devis en facture ?')) {
        showLoading();
        window.location.href = `../model/convertDevis.php?id=${id}`;
    }
}

document.getElementById('devisForm').addEventListener('submit', function(e) {
    e.preventDefault();
    showToast('info', 'Devis', 'Fonctionnalité de sauvegarde à configurer');
});

// Auto-fill price on change
document.addEventListener('change', function(e) {
    if (e.target.name && e.target.name.includes('[id_article]')) {
        updatePrix(e.target);
    }
});
</script>
