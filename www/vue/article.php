<?php
include 'entete.php';

if (!empty($_GET['id']) && !isset($_GET['page']) && !isset($_GET['s'])) {
    $articleEdit = getArticle($_GET['id']);
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Count & fetch
$filters = !empty($_GET['s']) ? $_GET : null;
$articles = getArticle(null, $filters, $limit, $offset);
$count = countArticle($filters);
$total_articles = $count['total'] ?? 0;
$total_pages = ceil($total_articles / $limit);

// Stats
$allArticles = getArticle();
$totalStock = 0; $expired = 0; $lowStock = 0;
if (!empty($allArticles) && is_array($allArticles)) {
    foreach ($allArticles as $a) {
        $totalStock += $a['quantite'];
        if (strtotime($a['date_expiration']) < time()) $expired++;
        elseif ($a['quantite'] <= 5) $lowStock++;
    }
}
?>

<div class="home-content">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>Catalogue Articles</h1>
            <p>Gérez votre inventaire de produits</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="article.php" class="btn-sm btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class='bx bx-reset'></i> Réinitialiser
            </a>
            <button onclick="window.print()" class="btn-sm btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
                <i class='bx bx-printer'></i> Imprimer
            </button>
        </div>
    </div>

    <!-- KPI Row -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">
        <div class="card" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none; box-shadow: 0 8px 24px rgba(99,102,241,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Total Articles</div>
                <div style="font-size: 30px; font-weight: 800;"><?= count($allArticles ?: []) ?></div>
                <div style="font-size: 11px; opacity: 0.75; margin-top: 4px;"><i class='bx bx-box'></i> En catalogue</div>
            </div>
            <i class='bx bx-box' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; box-shadow: 0 8px 24px rgba(16,185,129,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Stock Total</div>
                <div style="font-size: 30px; font-weight: 800;"><?= number_format($totalStock, 0, ',', ' ') ?></div>
                <div style="font-size: 11px; opacity: 0.75; margin-top: 4px;"><i class='bx bx-coin-stack'></i> Unités disponibles</div>
            </div>
            <i class='bx bx-coin-stack' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border: none; box-shadow: 0 8px 24px rgba(245,158,11,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Stock Faible</div>
                <div style="font-size: 30px; font-weight: 800;"><?= $lowStock ?></div>
                <div style="font-size: 11px; opacity: 0.75; margin-top: 4px;"><i class='bx bx-error'></i> À réapprovisionner</div>
            </div>
            <i class='bx bx-error' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; box-shadow: 0 8px 24px rgba(239,68,68,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Expirés</div>
                <div style="font-size: 30px; font-weight: 800;"><?= $expired ?></div>
                <div style="font-size: 11px; opacity: 0.75; margin-top: 4px;"><i class='bx bx-error-circle'></i> Articles périmés</div>
            </div>
            <i class='bx bx-error-circle' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
    </div>

    <!-- Main Grid -->
    <div style="display: grid; grid-template-columns: 360px 1fr; gap: 20px; align-items: start;">

        <!-- Form Card -->
        <div class="card animate-slide-up" style="position: sticky; top: 88px;">
            <div class="card-header" style="background: linear-gradient(135deg, #6366f1, #4f46e5); border-radius: 20px 20px 0 0;">
                <div class="title" style="color: white;">
                    <i class='bx bx-plus-circle'></i>
                    <?= !empty($articleEdit) ? "Modifier l'article" : "Nouvel article" ?>
                </div>
                <?php if (!empty($articleEdit)): ?>
                <a href="article.php" style="color: rgba(255,255,255,0.7); text-decoration: none; font-size: 20px; line-height: 1;" title="Annuler">
                    <i class='bx bx-x'></i>
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body" style="padding: 20px;">
                <form action="<?= !empty($articleEdit) ? "../model/modifArticle.php" : "../model/ajoutArticle.php" ?>" method="post" enctype="multipart/form-data" id="articleForm">
                    <input value="<?= !empty($articleEdit) ? $articleEdit['id'] : "" ?>" type="hidden" name="id">

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label for="nom_article"><i class='bx bx-tag' style="color: var(--primary); margin-right: 4px;"></i>Nom de l'article *</label>
                        <input value="<?= !empty($articleEdit) ? htmlspecialchars($articleEdit['nom_article']) : "" ?>" type="text" name="nom_article" id="nom_article" placeholder="Nom du produit" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label for="id_categorie"><i class='bx bx-category' style="color: var(--primary); margin-right: 4px;"></i>Catégorie *</label>
                        <select name="id_categorie" id="id_categorie" required>
                            <option value="">— Choisir une catégorie —</option>
                            <?php
                            $categories = getCategorie();
                            if (is_array($categories) && !empty($categories)) {
                                foreach ($categories as $cat) {
                                    $sel = (!empty($articleEdit) && $articleEdit['id_categorie'] == $cat['id']) ? 'selected' : '';
                                    echo "<option value='{$cat['id']}' $sel>{$cat['libelle_categorie']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-row" style="margin-bottom: 14px;">
                        <div class="form-group">
                            <label for="quantite"><i class='bx bx-hash' style="color: var(--primary); margin-right: 4px;"></i>Quantité *</label>
                            <input value="<?= !empty($articleEdit) ? $articleEdit['quantite'] : "" ?>" type="number" name="quantite" id="quantite" placeholder="0" min="0" required style="margin-top: 0;">
                        </div>
                        <div class="form-group">
                            <label for="unite"><i class='bx bx-package' style="color: var(--primary); margin-right: 4px;"></i>Unité *</label>
                            <select name="unite" id="unite" required style="margin-top: 0;">
                                <option value="Unit" <?= (!empty($articleEdit) && ($articleEdit['unite'] ?? '') == 'Unit') ? 'selected' : '' ?>>Unité (U)</option>
                                <option value="Kg" <?= (!empty($articleEdit) && ($articleEdit['unite'] ?? '') == 'Kg') ? 'selected' : '' ?>>Kilogramme (Kg)</option>
                                <option value="L" <?= (!empty($articleEdit) && ($articleEdit['unite'] ?? '') == 'L') ? 'selected' : '' ?>>Litre (L)</option>
                                <option value="Carton" <?= (!empty($articleEdit) && ($articleEdit['unite'] ?? '') == 'Carton') ? 'selected' : '' ?>>Carton</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row" style="margin-bottom: 14px;">
                        <div class="form-group">
                            <label for="prix_achat"><i class='bx bx-log-in-circle' style="color: var(--danger); margin-right: 4px;"></i>Prix d'achat *</label>
                            <input value="<?= !empty($articleEdit) ? $articleEdit['prix_achat'] : "" ?>" type="number" name="prix_achat" id="prix_achat" placeholder="0" min="0" required style="margin-top: 0;">
                        </div>
                        <div class="form-group">
                            <label for="prix_unitaire"><i class='bx bx-log-out-circle' style="color: var(--success); margin-right: 4px;"></i>Prix de vente *</label>
                            <input value="<?= !empty($articleEdit) ? $articleEdit['prix_unitaire'] : "" ?>" type="number" name="prix_unitaire" id="prix_unitaire" placeholder="0" min="0" step="0.01" required style="margin-top: 0;">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label for="poids_carton"><i class='bx bx-weight' style="color: var(--primary); margin-right: 4px;"></i>Poids/Carton (kg/u) *</label>
                        <input value="<?= !empty($articleEdit) ? $articleEdit['poids_carton'] : "1" ?>" type="number" name="poids_carton" id="poids_carton" placeholder="1" min="1" required>
                    </div>

                    <div class="form-row" style="margin-bottom: 14px;">
                        <div class="form-group">
                            <label for="date_fabrication"><i class='bx bx-calendar' style="color: var(--primary); margin-right: 4px;"></i>Date fabrication *</label>
                            <input value="<?= !empty($articleEdit) ? $articleEdit['date_fabrication'] : "" ?>" type="datetime-local" name="date_fabrication" id="date_fabrication" required>
                        </div>
                        <div class="form-group">
                            <label for="date_expiration"><i class='bx bx-calendar-x' style="color: var(--danger); margin-right: 4px;"></i>Date expiration *</label>
                            <input value="<?= !empty($articleEdit) ? $articleEdit['date_expiration'] : "" ?>" type="datetime-local" name="date_expiration" id="date_expiration" required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="images"><i class='bx bx-image' style="color: var(--primary); margin-right: 4px;"></i>Image</label>
                        <?php if (!empty($articleEdit) && !empty($articleEdit['images'])): ?>
                        <div style="margin-bottom: 8px;">
                            <img src="<?= $articleEdit['images'] ?>" alt="<?= $articleEdit['nom_article'] ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px; border: 2px solid var(--border);">
                        </div>
                        <?php endif; ?>
                        <input type="file" name="images" id="images" accept="image/*" onchange="previewImage(this)">
                        <div id="imagePreview" style="margin-top: 8px; display: none;">
                            <img id="previewImg" style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px; border: 2px solid var(--primary);">
                        </div>
                    </div>

                    <?php if (!empty($_SESSION['message']['text'])): ?>
                        <div class="alert <?= $_SESSION['message']['type'] ?>" style="margin-bottom: 14px;">
                            <i class='bx <?= $_SESSION['message']['type'] == 'success' ? 'bx-check-circle' : 'bx-error-circle' ?>'></i>
                            <?= $_SESSION['message']['text'] ?>
                        </div>
                    <?php unset($_SESSION['message']); endif; ?>

                    <button type="submit" style="width: 100%; justify-content: center; padding: 13px; font-size: 15px;">
                        <i class='bx bx-save'></i>
                        <?= !empty($articleEdit) ? "Modifier l'article" : "Ajouter l'article" ?>
                    </button>
                </form>
            </div>
        </div>

        <!-- Articles Table -->
        <div class="card animate-slide-up" style="animation-delay: 0.1s;">
            <div class="card-header">
                <div class="title"><i class='bx bx-list-ul'></i> Liste des articles</div>
                <span class="badge badge-primary"><?= $total_articles ?> article(s)</span>
            </div>

            <!-- Filters -->
            <div style="padding: 16px 24px; border-bottom: 1px solid var(--border-light); background: var(--bg);">
                <form action="" method="get" id="filterForm">
                    <input type="hidden" name="s" value="1">
                    <div style="display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 10px; align-items: end;">
                        <div>
                            <input type="text" name="nom_article" placeholder="🔍 Rechercher par nom..." value="<?= !empty($_GET['nom_article']) ? htmlspecialchars($_GET['nom_article']) : '' ?>" style="margin: 0;">
                        </div>
                        <div>
                            <select name="id_categorie" style="margin: 0;">
                                <option value="">Toutes catégories</option>
                                <?php
                                if (is_array($categories) && !empty($categories)) {
                                    foreach ($categories as $cat) {
                                        $sel = (!empty($_GET['id_categorie']) && $_GET['id_categorie'] == $cat['id']) ? 'selected' : '';
                                        echo "<option value='{$cat['id']}' $sel>{$cat['libelle_categorie']}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div>
                            <select name="statut_filter" style="margin: 0;" onchange="this.form.submit()">
                                <option value="">Tous statuts</option>
                                <option value="low" <?= (!empty($_GET['statut_filter']) && $_GET['statut_filter'] == 'low') ? 'selected' : '' ?>>Stock faible</option>
                                <option value="expired" <?= (!empty($_GET['statut_filter']) && $_GET['statut_filter'] == 'expired') ? 'selected' : '' ?>>Expirés</option>
                            </select>
                        </div>
                        <div style="display: flex; gap: 6px;">
                            <button type="submit" class="btn-sm" style="display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                <i class='bx bx-search'></i> Filtrer
                            </button>
                            <a href="article.php" class="btn-sm btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                <i class='bx bx-x'></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="mtable" style="border-radius: 0;">
                        <thead>
                            <tr>
                                <th>Article</th>
                                <th>Catégorie</th>
                                <th>Stock</th>
                                <th>Prix unitaire</th>
                                <th>Expiration</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($articles) && is_array($articles)) {
                                foreach ($articles as $value) {
                                    $isExpired = strtotime($value['date_expiration']) < time();
                                    $isLowStock = $value['quantite'] <= 5 && !$isExpired;
                            ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 42px; height: 42px; background: linear-gradient(135deg, #e0e7ff, #c7d2fe); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                <i class='bx bx-box' style="color: var(--primary); font-size: 18px;"></i>
                                            </div>
                                            <div>
                                                <strong style="font-size: 13px;"><?= htmlspecialchars($value['nom_article']) ?></strong>
                                                <div style="font-size: 11px; color: var(--gray); margin-top: 1px;">
                                                    Fab. <?= date('d/m/Y', strtotime($value['date_fabrication'])) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary"><?= htmlspecialchars($value['libelle_categorie']) ?></span>
                                    </td>
                                    <td>
                                        <div style="display: flex; flex-direction: column; gap: 4px; min-width: 100px;">
                                            <?php 
                                            $cartons = floor($value['quantite'] / max(1, $value['poids_carton']));
                                            $restantKg = $value['quantite'] % max(1, $value['poids_carton']);
                                            $stockText = $cartons . " Cartons";
                                            if ($restantKg > 0) $stockText .= " et " . $restantKg . " Kg";
                                            ?>
                                            <span class="badge badge-<?= $value['quantite'] <= 0 ? 'danger' : ($isLowStock ? 'warning' : 'success') ?>" title="<?= $value['quantite'] ?> <?= $value['unite'] ?> au total">
                                                <?= $cartons ?> Cartons (<?= $value['quantite'] ?> <?= $value['unite'] ?> tot.)
                                            </span>
                                            <div class="stock-bar">
                                                <?php
                                                $pct = min(100, ($value['quantite'] / max(50, $value['quantite'])) * 100);
                                                $barClass = $value['quantite'] <= 0 ? 'low' : ($isLowStock ? 'medium' : 'high');
                                                ?>
                                                <div class="stock-bar-fill <?= $barClass ?>" style="width: <?= $pct ?>%;"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <strong style="font-size: 14px; color: var(--dark);">
                                            <?= number_format($value['prix_unitaire'], 0, ',', ' ') ?> F
                                        </strong>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= $isExpired ? 'danger' : 'success' ?>">
                                            <?= date('d/m/Y', strtotime($value['date_expiration'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($isExpired): ?>
                                            <span class="badge badge-danger"><i class='bx bx-error-circle'></i> Expiré</span>
                                        <?php elseif ($isLowStock): ?>
                                            <span class="badge badge-warning"><i class='bx bx-error'></i> Stock faible</span>
                                        <?php elseif ($value['quantite'] <= 0): ?>
                                            <span class="badge badge-danger"><i class='bx bx-x-circle'></i> Rupture</span>
                                        <?php else: ?>
                                            <span class="badge badge-success"><i class='bx bx-check-circle'></i> Disponible</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="?id=<?= $value['id'] ?>" class="btn-sm" style="background: linear-gradient(135deg, #3b82f6, #2563eb); text-decoration: none; display: inline-flex; align-items: center; gap: 4px; padding: 6px 10px; border-radius: 6px; color: white;" title="Modifier">
                                                <i class='bx bx-edit-alt'></i>
                                            </a>
                                            <button onclick="deleteArticle(<?= $value['id'] ?>, '<?= addslashes($value['nom_article']) ?>')" class="btn-sm btn-danger" style="display: inline-flex; align-items: center; gap: 4px;" title="Supprimer">
                                                <i class='bx bx-trash'></i>
                                            </button>
                                            <button onclick="viewDetails(<?= $value['id'] ?>, '<?= addslashes($value['nom_article']) ?>', '<?= addslashes($value['libelle_categorie']) ?>', <?= $value['quantite'] ?>, <?= $value['prix_unitaire'] ?>, '<?= date('d/m/Y', strtotime($value['date_fabrication'])) ?>', '<?= date('d/m/Y', strtotime($value['date_expiration'])) ?>', <?= $value['poids_carton'] ?>, <?= $value['prix_achat'] ?>, '<?= $value['unite'] ?>')" class="btn-sm btn-secondary" style="display: inline-flex; align-items: center; gap: 4px;" title="Détails">
                                                <i class='bx bx-show'></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class='bx bx-inbox'></i>
                                            <p>Aucun article trouvé</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="pagination" style="padding: 16px 24px;">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?><?= !empty($_GET['s']) ? '&s=1&nom_article=' . urlencode($_GET['nom_article'] ?? '') : '' ?>">
                            <i class='bx bx-chevron-left'></i>
                        </a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a class="<?= $i == $page ? 'active' : '' ?>" href="?page=<?= $i ?><?= !empty($_GET['s']) ? '&s=1&nom_article=' . urlencode($_GET['nom_article'] ?? '') : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?= $page + 1 ?><?= !empty($_GET['s']) ? '&s=1&nom_article=' . urlencode($_GET['nom_article'] ?? '') : '' ?>">
                            <i class='bx bx-chevron-right'></i>
                        </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>
</section>

<!-- Article Detail Modal -->
<div id="articleModal" class="modal">
    <div class="modal-content" style="max-width: 520px;">
        <div class="modal-header" style="background: linear-gradient(135deg, #6366f1, #4f46e5); border-radius: 24px 24px 0 0;">
            <h3 class="modal-title" id="modalArticleName" style="color: white;"></h3>
            <button class="modal-close" onclick="closeModal()" style="background: rgba(255,255,255,0.2); color: white;">×</button>
        </div>
        <div class="modal-body">
            <div id="modalDetails"></div>
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="btn-secondary">Fermer</button>
        </div>
    </div>
</div>

<?php include 'pied.php'; ?>
<div id="toastContainer" class="toast-container"></div>
<div id="loadingOverlay" class="loading-overlay hidden"><div class="loading-spinner"></div></div>

<script>


function deleteArticle(id, name) {
    if (confirm(`Supprimer l'article "${name}" ?\nCette action est irréversible.`)) {
        showLoading();
        window.location.href = `../model/deleteArticle.php?id=${id}`;
    }
}

function viewDetails(id, name, categorie, quantite, prix, dateFab, dateExp, poidsCarton, prixAchat, unite) {
    document.getElementById('modalArticleName').textContent = name;

    const cartons = Math.floor(quantite / Math.max(1, poidsCarton));
    const stockText = `${quantite} ${unite} (${cartons} Cartons)`;

    const marge = prix - prixAchat;
    const margePct = prixAchat > 0 ? Math.round((marge / prixAchat) * 100) : 0;

    const stockBadge = quantite <= 0 ? 'badge-danger' : (quantite <= 5 ? 'badge-warning' : 'badge-success');
    document.getElementById('modalDetails').innerHTML = `
        <div style="display: flex; flex-direction: column; gap: 10px;">
            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid var(--border-light);">
                <span style="color: var(--gray); font-size: 13px;">Catégorie</span>
                <span class="badge badge-primary">${categorie}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid var(--border-light);">
                <span style="color: var(--gray); font-size: 13px;">Stock</span>
                <span class="badge ${stockBadge}">${stockText}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid var(--border-light);">
                <span style="color: var(--gray); font-size: 13px;">Prix d'achat</span>
                <strong style="color: var(--danger);">${parseInt(prixAchat).toLocaleString('fr-FR')} F</strong>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid var(--border-light);">
                <span style="color: var(--gray); font-size: 13px;">Prix de vente</span>
                <strong style="color: var(--success);">${parseInt(prix).toLocaleString('fr-FR')} F</strong>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid var(--border-light);">
                <span style="color: var(--gray); font-size: 13px;">Marge</span>
                <span class="badge badge-info">${marge.toLocaleString('fr-FR')} F (${margePct}%)</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid var(--border-light);">
                <span style="color: var(--gray); font-size: 13px;">Fabrication</span>
                <span style="font-weight: 600;">${dateFab}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 8px 0;">
                <span style="color: var(--gray); font-size: 13px;">Expiration</span>
                <span style="font-weight: 600; color: var(--danger);">${dateExp}</span>
            </div>
        </div>
    `;

    document.getElementById('articleModal').classList.add('show');
}

function closeModal() {
    document.getElementById('articleModal').classList.remove('show');
}

document.getElementById('articleModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>