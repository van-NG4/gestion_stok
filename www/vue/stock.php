<?php
include 'entete.php';
include '../model/stockFunctions.php';

$alerts = getStockAlerts();
$critiques = array_filter($alerts, fn($a) => ($a['statut_stock'] ?? '') === 'critique');
$faibles = array_filter($alerts, fn($a) => ($a['statut_stock'] ?? '') === 'faible');
?>

<div class="home-content">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>Gestion du Stock</h1>
            <p>Surveillez les niveaux de stock et gérez les alertes</p>
        </div>
        <a href="article.php" class="btn-sm" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
            <i class='bx bx-plus'></i> Ajouter un article
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="overview-boxes" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 24px;">
        <div class="card" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; box-shadow: 0 8px 32px rgba(239,68,68,0.4);">
            <div class="right-side">
                <div class="box-topic">Stock Critique</div>
                <div class="number"><?php echo count($critiques); ?></div>
                <div class="indicator"><i class='bx bx-error'></i><span class="text">Rupture imminente</span></div>
            </div>
            <i class='bx bx-error cart'></i>
        </div>

        <div class="card" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border: none; box-shadow: 0 8px 32px rgba(245,158,11,0.4);">
            <div class="right-side">
                <div class="box-topic">Stock Faible</div>
                <div class="number"><?php echo count($faibles); ?></div>
                <div class="indicator"><i class='bx bx-error-circle'></i><span class="text">À réapprovisionner</span></div>
            </div>
            <i class='bx bx-error-circle cart'></i>
        </div>

        <div class="card" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none; box-shadow: 0 8px 32px rgba(99,102,241,0.4);">
            <div class="right-side">
                <div class="box-topic">Total Alertes</div>
                <div class="number"><?php echo count($alerts); ?></div>
                <div class="indicator"><i class='bx bx-bell'></i><span class="text">Articles concernés</span></div>
            </div>
            <i class='bx bx-bell cart'></i>
        </div>
    </div>

    <!-- Stock Alerts Table -->
    <div class="card animate-slide-up">
        <div class="card-header">
            <div class="title">
                <i class='bx bx-coin-stack'></i>
                Alertes de Stock
                <?php if (count($alerts) > 0): ?>
                    <span class="badge badge-danger" style="margin-left: 8px;"><?= count($alerts) ?></span>
                <?php endif; ?>
            </div>
            <div style="display: flex; gap: 8px;">
                <button onclick="window.print()" class="btn-sm btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
                    <i class='bx bx-printer'></i> Imprimer
                </button>
            </div>
        </div>
        <div class="card-body" style="padding: 0;">
            <?php if (!empty($alerts)): ?>
            <div class="table-responsive">
                <table class="mtable" style="border-radius: 0;">
                    <thead>
                        <tr>
                            <th>Article</th>
                            <th>Stock Actuel</th>
                            <th>Seuil Alerte</th>
                            <th>Niveau</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alerts as $alert):
                            $qty = (int)$alert['quantite'];
                            $seuil = (int)($alert['seuil_alerte'] ?? 10);
                            $maxStock = max($seuil * 3, 30);
                            $pct = min(100, round(($qty / $maxStock) * 100));
                            $barClass = $qty <= 0 ? 'low' : ($qty <= $seuil ? 'medium' : 'high');
                        ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #e0e7ff, #c7d2fe); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                        <i class='bx bx-box' style="color: var(--primary); font-size: 16px;"></i>
                                    </div>
                                    <strong><?= htmlspecialchars($alert['nom_article']) ?></strong>
                                </div>
                            </td>
                            <td>
                                <?php 
                                $pc = max(1, (int)($alert['poids_carton'] ?? 1));
                                $cts = floor($qty / $pc);
                                $kgs = $qty % $pc;
                                $stxt = $cts . " Cts";
                                if ($kgs > 0) $stxt .= " " . $kgs . " Kg";
                                ?>
                                <span class="badge badge-<?= $qty <= 0 ? 'danger' : ($qty <= $seuil ? 'warning' : 'success') ?>" title="<?= $qty ?> Kg total">
                                    <?= $stxt ?>
                                </span>
                            </td>
                            <td style="color: var(--gray);"><?= $seuil ?> unités</td>
                            <td style="min-width: 120px;">
                                <div style="font-size: 11px; color: var(--gray); margin-bottom: 4px;"><?= $pct ?>%</div>
                                <div class="stock-bar">
                                    <div class="stock-bar-fill <?= $barClass ?>" style="width: <?= $pct ?>%;"></div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-<?= $alert['statut_stock'] ?? 'faible' ?>">
                                    <i class='bx <?= ($alert['statut_stock'] ?? '') === 'critique' ? 'bx-error-circle' : 'bx-error' ?>'></i>
                                    <?= ucfirst($alert['statut_stock'] ?? 'Faible') ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="commande.php" class="btn-sm btn-success" style="text-decoration: none; display: inline-flex; align-items: center; gap: 4px;" title="Réapprovisionner">
                                        <i class='bx bx-plus-circle'></i> Commander
                                    </a>
                                    <a href="article.php?id=<?= $alert['id'] ?? '' ?>" class="btn-sm btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 4px;" title="Modifier">
                                        <i class='bx bx-edit-alt'></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state" style="padding: 60px;">
                <i class='bx bx-check-shield' style="color: var(--success); opacity: 0.6;"></i>
                <p style="color: var(--success); font-weight: 600;">Tous les stocks sont à un niveau satisfaisant !</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>
</section>

<?php include 'pied.php'; ?>

<div id="toastContainer" class="toast-container"></div>
<div id="loadingOverlay" class="loading-overlay hidden"><div class="loading-spinner"></div></div>
