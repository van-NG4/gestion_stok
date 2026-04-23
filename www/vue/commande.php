<?php
include 'entete.php';

if (!empty($_GET['id'])) {
    $commandeEdit = getCommande($_GET['id']);
}

$commandes = getCommande();
$totalCommandes = 0;
$nbCommandes = 0;
if (!empty($commandes) && is_array($commandes)) {
    $nbCommandes = count($commandes);
    foreach ($commandes as $c) $totalCommandes += $c['prix'];
}
?>

<div class="home-content">

    <div class="page-header">
        <div>
            <h1>Commandes Fournisseurs</h1>
            <p>Gérez vos approvisionnements et commandes</p>
        </div>
        <button onclick="window.print()" class="btn-sm btn-secondary" style="display:inline-flex;align-items:center;gap:6px;">
            <i class='bx bx-printer'></i> Imprimer
        </button>
    </div>

    <!-- KPI Row -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px;">
        <div class="card" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; border: none; box-shadow: 0 8px 24px rgba(139,92,246,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Total Commandes</div>
                <div style="font-size: 30px; font-weight: 800;"><?= $nbCommandes ?></div>
                <div style="font-size: 11px; opacity: 0.75; margin-top: 4px;"><i class='bx bx-clipboard'></i> Enregistrées</div>
            </div>
            <i class='bx bx-clipboard' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #06b6d4, #0891b2); color: white; border: none; box-shadow: 0 8px 24px rgba(6,182,212,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Montant Total</div>
                <div style="font-size: 24px; font-weight: 800;"><?= number_format($totalCommandes, 0, ',', ' ') ?> F</div>
                <div style="font-size: 11px; opacity: 0.75; margin-top: 4px;"><i class='bx bx-dollar-circle'></i> Investissement</div>
            </div>
            <i class='bx bx-money' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; box-shadow: 0 8px 24px rgba(16,185,129,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Commande Moy.</div>
                <div style="font-size: 24px; font-weight: 800;"><?= $nbCommandes > 0 ? number_format($totalCommandes / $nbCommandes, 0, ',', ' ') : 0 ?> F</div>
                <div style="font-size: 11px; opacity: 0.75; margin-top: 4px;"><i class='bx bx-trending-up'></i> Par commande</div>
            </div>
            <i class='bx bx-trending-up' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
    </div>

    <!-- Main Grid -->
    <div style="display: grid; grid-template-columns: 360px 1fr; gap: 20px; align-items: start;">

        <!-- Form Card -->
        <div class="card animate-slide-up" style="position: sticky; top: 88px;">
            <div class="card-header" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); border-radius: 20px 20px 0 0;">
                <div class="title" style="color: white;">
                    <i class='bx bx-plus-circle'></i>
                    <?= !empty($commandeEdit) ? "Modifier la commande" : "Nouvelle commande" ?>
                </div>
                <?php if (!empty($commandeEdit)): ?>
                <a href="commande.php" style="color: rgba(255,255,255,0.7); text-decoration: none; font-size: 20px; line-height: 1;">
                    <i class='bx bx-x'></i>
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body" style="padding: 20px;">
                <form action="<?= !empty($commandeEdit) ? "../model/modifCommande.php" : "../model/ajoutCommande.php" ?>" method="post">
                    <input value="<?= !empty($commandeEdit) ? $commandeEdit['id'] : "" ?>" type="hidden" name="id">

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label for="id_article"><i class='bx bx-box' style="color: var(--primary); margin-right: 4px;"></i>Article *</label>
                        <select onchange="setPrixCommande()" name="id_article" id="id_article" required>
                            <option value="">— Choisir un article —</option>
                            <?php
                            $articles = getArticle();
                            if (!empty($articles) && is_array($articles)) {
                                foreach ($articles as $art) {
                                    $sel = (!empty($commandeEdit) && $commandeEdit['idArticle'] == $art['id']) ? 'selected' : '';
                                    echo "<option data-prix='{$art['prix_unitaire']}' value='{$art['id']}' $sel>{$art['nom_article']} — {$art['quantite']} en stock</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label for="id_fournisseur"><i class='bx bx-buildings' style="color: var(--primary); margin-right: 4px;"></i>Fournisseur *</label>
                        <select name="id_fournisseur" id="id_fournisseur" required>
                            <option value="">— Choisir un fournisseur —</option>
                            <?php
                            $fournisseurs = getFournisseur();
                            if (!empty($fournisseurs) && is_array($fournisseurs)) {
                                foreach ($fournisseurs as $f) {
                                    $sel = (!empty($commandeEdit) && $commandeEdit['idFournisseur'] == $f['id']) ? 'selected' : '';
                                    echo "<option value='{$f['id']}' $sel>{$f['nom']} {$f['prenom']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-row" style="margin-bottom: 14px;">
                        <div class="form-group">
                            <label for="quantite"><i class='bx bx-hash' style="color: var(--primary); margin-right: 4px;"></i>Quantité *</label>
                            <input onkeyup="setPrixCommande()" value="<?= !empty($commandeEdit) ? $commandeEdit['quantite'] : "" ?>" type="number" name="quantite" id="quantite" placeholder="0" min="1" required>
                        </div>
                        <div class="form-group">
                            <label for="prix"><i class='bx bx-dollar' style="color: var(--success); margin-right: 4px;"></i>Prix total</label>
                            <input value="<?= !empty($commandeEdit) ? $commandeEdit['prix'] : "" ?>" type="number" name="prix" id="prix" placeholder="Auto-calculé" style="background: var(--bg-2); font-weight: 700; color: var(--success);">
                        </div>
                    </div>

                    <?php if (!empty($_SESSION['message']['text'])): ?>
                        <div class="alert <?= $_SESSION['message']['type'] ?>" style="margin-bottom: 14px;">
                            <i class='bx <?= $_SESSION['message']['type'] == 'success' ? 'bx-check-circle' : 'bx-error-circle' ?>'></i>
                            <?= $_SESSION['message']['text'] ?>
                        </div>
                    <?php unset($_SESSION['message']); endif; ?>

                    <button type="submit" style="width: 100%; justify-content: center; padding: 13px; font-size: 15px; background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                        <i class='bx bx-save'></i>
                        <?= !empty($commandeEdit) ? "Modifier la commande" : "Enregistrer la commande" ?>
                    </button>
                </form>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card animate-slide-up" style="animation-delay: 0.1s;">
            <div class="card-header">
                <div class="title"><i class='bx bx-list-ul'></i> Historique des commandes</div>
                <span class="badge badge-primary"><?= $nbCommandes ?> commande(s)</span>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="mtable" style="border-radius: 0;">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Article</th>
                                <th>Fournisseur</th>
                                <th>Quantité</th>
                                <th>Montant</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($commandes) && is_array($commandes)) {
                                foreach ($commandes as $value) {
                            ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; flex-direction: column; gap: 2px;">
                                            <strong style="font-size: 13px;"><?= date('d/m/Y', strtotime($value['date_commande'])) ?></strong>
                                            <small style="color: var(--gray); font-size: 11px;"><?= date('H:i', strtotime($value['date_commande'])) ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <div style="width: 34px; height: 34px; background: linear-gradient(135deg, #ede9fe, #ddd6fe); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                <i class='bx bx-box' style="color: #7c3aed; font-size: 15px;"></i>
                                            </div>
                                            <strong style="font-size: 13px;"><?= htmlspecialchars($value['nom_article']) ?></strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <div style="width: 30px; height: 30px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 11px; font-weight: 700; color: #d97706;">
                                                <?= strtoupper(substr($value['nom'], 0, 1)) ?>
                                            </div>
                                            <span style="font-size: 13px; font-weight: 600;"><?= htmlspecialchars($value['nom'] . ' ' . $value['prenom']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-info"><?= $value['quantite'] ?> unités</span>
                                    </td>
                                    <td>
                                        <strong style="color: var(--primary); font-size: 14px; font-weight: 700;">
                                            <?= number_format($value['prix'], 0, ',', ' ') ?> F
                                        </strong>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="recuCommande.php?id=<?= $value['id'] ?>" class="btn-sm btn-success" style="text-decoration: none; display: inline-flex; align-items: center; gap: 4px;" title="Reçu">
                                                <i class='bx bx-receipt'></i>
                                            </a>
                                            <button onclick="annuleCommande(<?= $value['id'] ?>, <?= $value['idArticle'] ?>, <?= $value['quantite'] ?>)" class="btn-sm btn-danger" style="display: inline-flex; align-items: center; gap: 4px;" title="Annuler">
                                                <i class='bx bx-x-circle'></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <i class='bx bx-clipboard'></i>
                                            <p>Aucune commande enregistrée</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!empty($commandes) && is_array($commandes)): ?>
                <div style="padding: 14px 24px; background: var(--bg); border-top: 1px solid var(--border-light); display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 13px; color: var(--gray);"><?= $nbCommandes ?> commande(s)</span>
                    <strong style="font-size: 16px; color: var(--primary);">Total : <?= number_format($totalCommandes, 0, ',', ' ') ?> F</strong>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>
</section>

<?php include 'pied.php'; ?>
<div id="toastContainer" class="toast-container"></div>
<div id="loadingOverlay" class="loading-overlay hidden"><div class="loading-spinner"></div></div>

<script>
function setPrixCommande() {
    const article = document.querySelector('#id_article');
    const quantite = document.querySelector('#quantite');
    const prix = document.querySelector('#prix');
    if (!article || !quantite || !prix) return;
    const prixUnitaire = article.options[article.selectedIndex]?.getAttribute('data-prix') || 0;
    prix.value = Number(quantite.value) * Number(prixUnitaire);
}

function annuleCommande(idCommande, idArticle, quantite) {
    if (confirm(`Annuler cette commande de ${quantite} unité(s) ?`)) {
        window.location.href = `../model/annuleCommande.php?idCommande=${idCommande}&idArticle=${idArticle}&quantite=${quantite}`;
    }
}
</script>