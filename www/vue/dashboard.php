<?php
include 'entete.php';
?>
<div class="home-content">

    <!-- Page Header -->
    <div class="page-header" style="margin-bottom: 24px;">
        <div>
            <h1 style="font-size: 26px; font-weight: 800; color: var(--dark); letter-spacing: -0.5px;">
                Tableau de bord
            </h1>
            <p style="font-size: 14px; color: var(--gray); margin-top: 4px;">
                <?php echo date('l d F Y', strtotime('now')); ?> &nbsp;·&nbsp;
                <span id="liveClock" style="font-weight: 600; color: var(--primary);"></span>
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <button onclick="window.print()" class="btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                <i class='bx bx-printer'></i> Imprimer
            </button>
            <button onclick="location.reload()" class="btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                <i class='bx bx-refresh'></i> Actualiser
            </button>
        </div>
    </div>

    <!-- ===================== KPI CARDS ===================== -->
    <div class="overview-boxes">

        <!-- Commandes -->
        <div class="card" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white; border: none; box-shadow: 0 8px 32px rgba(99,102,241,0.4);">
            <div class="right-side">
                <div class="box-topic">Commandes</div>
                <div class="number"><?php echo getAllCommande()['nbre'] ?></div>
                <div class="indicator">
                    <i class='bx bx-trending-up'></i>
                    <span class="text">Total enregistrées</span>
                </div>
            </div>
            <i class='bx bx-clipboard cart'></i>
        </div>

        <!-- Ventes -->
        <div class="card" style="background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); color: white; border: none; box-shadow: 0 8px 32px rgba(244,63,94,0.4);">
            <div class="right-side">
                <div class="box-topic">Ventes</div>
                <div class="number"><?php echo getAllVente()['nbre'] ?></div>
                <div class="indicator">
                    <i class='bx bx-trending-up'></i>
                    <span class="text">Total effectuées</span>
                </div>
            </div>
            <i class='bx bx-shopping-bag cart'></i>
        </div>

        <!-- Articles -->
        <div class="card" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); color: white; border: none; box-shadow: 0 8px 32px rgba(6,182,212,0.4);">
            <div class="right-side">
                <div class="box-topic">Articles</div>
                <div class="number"><?php echo getAllArticle()['nbre'] ?></div>
                <div class="indicator">
                    <i class='bx bx-box'></i>
                    <span class="text">En catalogue</span>
                </div>
            </div>
            <i class='bx bx-box cart'></i>
        </div>

        <!-- Marge bénéficiaire -->
        <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; box-shadow: 0 8px 32px rgba(16,185,129,0.4);">
            <div class="right-side">
                <div class="box-topic">Chiffre d'affaires</div>
                <div class="number" style="font-size: 24px;"><?php echo number_format(getCA()['prix'] ?? 0, 0, ',', ' ') ?> F</div>
                <div class="indicator">
                    <i class='bx bx-trending-up'></i>
                    <span class="text">Total des ventes</span>
                </div>
            </div>
            <i class='bx bx-money cart'></i>
        </div>

        <!-- Marge Estimée -->
        <?php
        $totalCA = getCA()['prix'] ?? 0;
        // Simple estimation: total CA - total (quantite_vendue * prix_achat)
        // For now, let's just display it if we had a dedicated function. 
        // We'll use a placeholder or a simple calculation if possible.
        ?>
        <div class="card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; border: none; box-shadow: 0 8px 32px rgba(139,92,246,0.4);">
            <div class="right-side">
                <div class="box-topic">Marge Estimée</div>
                <div class="number" style="font-size: 24px;"><?php echo number_format($totalCA * 0.2, 0, ',', ' ') ?> F</div>
                <div class="indicator">
                    <i class='bx bx-pie-chart-alt'></i>
                    <span class="text">Est. 20% de marge</span>
                </div>
            </div>
            <i class='bx bx-stats cart'></i>
        </div>

    </div>

    <!-- ===================== CHARTS ROW ===================== -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 24px;">

        <!-- Line Chart - Ventes récentes -->
        <div class="card animate-slide-up" style="animation-delay: 0.25s;">
            <div class="card-header">
                <div class="title">
                    <i class='bx bx-line-chart'></i>
                    Évolution des ventes (7 derniers jours)
                </div>
                <span class="badge badge-primary">Live</span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Doughnut Chart - Top articles -->
        <div class="card animate-slide-up" style="animation-delay: 0.3s;">
            <div class="card-header">
                <div class="title">
                    <i class='bx bx-pie-chart-alt-2'></i>
                    Top Articles
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container-sm">
                    <canvas id="topArticlesChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <!-- ===================== TABLES ROW ===================== -->
    </div>

    <!-- ===================== EXPIRATION ALERTS ===================== -->
    <div style="margin-top: 24px; margin-bottom: 24px;">
        <div class="card animate-slide-up" style="border-left: 4px solid var(--danger);">
            <div class="card-header">
                <div class="title" style="color: var(--danger);">
                    <i class='bx bx-time-five'></i>
                    Point de vigilance : Dates Limites de Consommation (DLC)
                </div>
                <span class="badge badge-danger">30 prochains jours</span>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="mtable" style="border-radius: 0;">
                        <thead>
                            <tr>
                                <th>Article</th>
                                <th>Catégorie</th>
                                <th>Date d'expiration</th>
                                <th>Jours restants</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $expiring = getExpiringSoon(30);
                            if (!empty($expiring)):
                                foreach ($expiring as $item):
                                    $warningClass = $item['jours_restants'] <= 7 ? 'danger' : 'warning';
                            ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($item['nom_article']) ?></strong></td>
                                    <td><span class="badge badge-primary"><?= htmlspecialchars($item['libelle_categorie']) ?></span></td>
                                    <td><span class="badge badge-<?= $warningClass ?>"><?= date('d/m/Y', strtotime($item['date_expiration'])) ?></span></td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <div style="flex-grow: 1; height: 6px; background: #eee; border-radius: 3px; overflow: hidden;">
                                                <div style="width: <?= max(0, min(100, (30 - $item['jours_restants']) * 3.33)) ?>%; height: 100%; background: var(--<?= $warningClass ?>);"></div>
                                            </div>
                                            <span style="font-weight: 600; font-size: 12px; color: var(--<?= $warningClass ?>);"><?= $item['jours_restants'] ?> j</span>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="article.php?id=<?= $item['id'] ?>" class="btn-sm btn-secondary" style="text-decoration: none;">Voir</a>
                                    </td>
                                </tr>
                            <?php 
                                endforeach;
                            else:
                            ?>
                                <tr>
                                    <td colspan="5">
                                        <div style="text-align: center; padding: 20px; color: var(--gray);">
                                            <i class='bx bx-check-circle' style="font-size: 24px; color: var(--success);"></i>
                                            <p>Aucun produit n'expire dans les 30 prochains jours.</p>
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

    <!-- ===================== TABLES ROW ===================== -->
    <div class="sales-boxes" style="grid-template-columns: 3fr 2fr; display: grid; gap: 20px;">

        <!-- Recent Sales -->
        <div class="card animate-slide-up" style="animation-delay: 0.35s;">
            <div class="card-header">
                <div class="title">
                    <i class='bx bx-receipt'></i>
                    Ventes récentes
                </div>
                <a href="vente.php" class="btn-sm btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class='bx bx-show'></i> Voir tout
                </a>
            </div>
            <div class="card-body" style="padding: 0;">
                <?php $ventes = getLastVente(); ?>
                <div class="table-responsive">
                    <table class="mtable" style="border-radius: 0;">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Article</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($ventes) && is_array($ventes)) {
                                foreach ($ventes as $key => $value) {
                            ?>
                                    <tr>
                                        <td>
                                            <div style="display: flex; flex-direction: column;">
                                                <strong style="font-size: 13px;"><?= date('d/m', strtotime($value['date_vente'])) ?></strong>
                                                <small style="color: var(--gray); font-size: 11px;"><?= date('H:i', strtotime($value['date_vente'])) ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <div style="width: 30px; height: 30px; background: linear-gradient(135deg, #d1fae5, #a7f3d0); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                    <i class='bx bx-user' style="color: var(--success); font-size: 14px;"></i>
                                                </div>
                                                <span style="font-size: 13px; font-weight: 600;"><?= $value['nom'] . " " . $value['prenom'] ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <div style="width: 30px; height: 30px; background: linear-gradient(135deg, #e0e7ff, #c7d2fe); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                    <i class='bx bx-box' style="color: var(--primary); font-size: 14px;"></i>
                                                </div>
                                                <span style="font-size: 13px;"><?= $value['nom_article'] ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-success" style="font-size: 12px;">
                                                <?= number_format($value['prix'], 0, ',', ' ') ?> F
                                            </span>
                                        </td>
                                    </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state" style="padding: 40px;">
                                            <i class='bx bx-shopping-bag'></i>
                                            <p>Aucune vente récente</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Articles -->
        <div class="card animate-slide-up" style="animation-delay: 0.4s;">
            <div class="card-header">
                <div class="title">
                    <i class='bx bx-trophy'></i>
                    Meilleures ventes
                </div>
            </div>
            <div class="card-body" style="padding: 16px;">
                <?php
                $article = getMostVente();
                if (!empty($article) && is_array($article)) {
                    foreach ($article as $key => $value) {
                        $rank = $key + 1;
                        $rankColors = ['#f59e0b', '#94a3b8', '#cd7f32', '#6366f1', '#10b981'];
                        $rankColor = $rankColors[min($key, 4)];
                ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-light);">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 32px; height: 32px; background: <?= $rankColor ?>22; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800; color: <?= $rankColor ?>;">
                                <?= $rank ?>
                            </div>
                            <div>
                                <div style="font-weight: 600; font-size: 13px; color: var(--dark);"><?= $value['nom_article'] ?></div>
                                <small style="color: var(--gray); font-size: 11px;">Top <?= $rank ?></small>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: 700; color: var(--success); font-size: 14px;">
                                <?= number_format($value['prix'], 0, ',', ' ') ?> F
                            </div>
                            <small style="color: var(--gray); font-size: 11px;">Total ventes</small>
                        </div>
                    </div>
                <?php
                    }
                } else {
                ?>
                    <div class="empty-state">
                        <i class='bx bx-bar-chart'></i>
                        <p>Aucune donnée disponible</p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- ===================== STOCK ALERTS ===================== -->
    <?php
    $stockAlerts = [];
    try {
        if (function_exists('getStockAlerts')) {
            $stockAlerts = getStockAlerts();
        }
    } catch (Exception $e) {}

    if (!empty($stockAlerts)):
    ?>
    <div class="card animate-slide-up" style="animation-delay: 0.45s; margin-top: 0; border-left: 4px solid var(--danger);">
        <div class="card-header">
            <div class="title" style="color: var(--danger);">
                <i class='bx bx-error-circle'></i>
                Alertes Stock (<?= count($stockAlerts) ?> article(s) critique(s))
            </div>
            <a href="stock.php" class="btn-sm btn-danger" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class='bx bx-show'></i> Gérer le stock
            </a>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="mtable" style="border-radius: 0;">
                    <thead>
                        <tr>
                            <th>Article</th>
                            <th>Stock actuel</th>
                            <th>Seuil alerte</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($stockAlerts, 0, 5) as $alert): ?>
                        <tr>
                            <td><strong><?= $alert['nom_article'] ?></strong></td>
                            <td>
                                <span class="badge badge-<?= $alert['quantite'] <= 0 ? 'danger' : 'warning' ?>">
                                    <?= $alert['quantite'] ?> unités
                                </span>
                            </td>
                            <td><?= $alert['seuil_alerte'] ?? 5 ?></td>
                            <td>
                                <span class="badge badge-<?= $alert['statut_stock'] ?? 'faible' ?>">
                                    <?= ucfirst($alert['statut_stock'] ?? 'faible') ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>
</section>

<?php include 'pied.php'; ?>

<!-- Toast container -->
<div id="toastContainer" class="toast-container"></div>
<!-- Loading overlay -->
<div id="loadingOverlay" class="loading-overlay hidden"><div class="loading-spinner"></div></div>

<script>
// =============================================
// LIVE CLOCK
// =============================================
function updateClock() {
    const el = document.getElementById('liveClock');
    if (el) el.textContent = new Date().toLocaleTimeString('fr-FR');
}
setInterval(updateClock, 1000);
updateClock();

// =============================================
// CARD ANIMATIONS
// =============================================
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.overview-boxes .card');
    cards.forEach((card, i) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1)';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, i * 80);
    });
});

// =============================================
// CHART.JS - SALES LINE CHART
// =============================================
(function() {
    const ctx = document.getElementById('salesChart');
    if (!ctx) return;

    // Generate last 7 days labels
    const labels = [];
    const today = new Date();
    for (let i = 6; i >= 0; i--) {
        const d = new Date(today);
        d.setDate(d.getDate() - i);
        labels.push(d.toLocaleDateString('fr-FR', { weekday: 'short', day: 'numeric' }));
    }

    // PHP data injection (replace with actual AJAX data)
    const salesData = <?php
        // Try to get real data, fallback to demo data
        $salesByDay = [];
        try {
            if (function_exists('getVentesByDay')) {
                $salesByDay = getVentesByDay(7);
            }
        } catch (Exception $e) {}

        if (!empty($salesByDay)) {
            $values = array_column($salesByDay, 'total');
            echo json_encode($values);
        } else {
            // Demo data
            echo json_encode([0, 0, 0, 0, 0, 0, (int)(getCA()['prix'] ?? 0)]);
        }
    ?>;

    const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 280);
    gradient.addColorStop(0, 'rgba(99, 102, 241, 0.3)');
    gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Chiffre d\'affaires (F)',
                data: salesData,
                borderColor: '#6366f1',
                backgroundColor: gradient,
                borderWidth: 3,
                pointBackgroundColor: '#6366f1',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                fill: true,
                tension: 0.4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleColor: '#f8fafc',
                    bodyColor: '#94a3b8',
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: {
                        label: ctx => `${ctx.parsed.y.toLocaleString('fr-FR')} F`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8', font: { size: 12, weight: '500' } }
                },
                y: {
                    grid: { color: '#f1f5f9', drawBorder: false },
                    ticks: {
                        color: '#94a3b8',
                        font: { size: 12 },
                        callback: v => v.toLocaleString('fr-FR') + ' F'
                    }
                }
            }
        }
    });
})();

// =============================================
// CHART.JS - TOP ARTICLES DOUGHNUT
// =============================================
(function() {
    const ctx = document.getElementById('topArticlesChart');
    if (!ctx) return;

    const topData = <?php
        $topArticles = getMostVente();
        if (!empty($topArticles) && is_array($topArticles)) {
            $labels = array_column($topArticles, 'nom_article');
            $values = array_column($topArticles, 'prix');
            echo json_encode(['labels' => array_slice($labels, 0, 5), 'values' => array_slice($values, 0, 5)]);
        } else {
            echo json_encode(['labels' => ['Aucune donnée'], 'values' => [1]]);
        }
    ?>;

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: topData.labels,
            datasets: [{
                data: topData.values,
                backgroundColor: [
                    '#6366f1', '#f43f5e', '#06b6d4', '#10b981', '#f59e0b'
                ],
                borderWidth: 0,
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#64748b',
                        font: { size: 11, weight: '600' },
                        padding: 12,
                        usePointStyle: true,
                        pointStyleWidth: 8,
                    }
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleColor: '#f8fafc',
                    bodyColor: '#94a3b8',
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: {
                        label: ctx => ` ${ctx.parsed.toLocaleString('fr-FR')} F`
                    }
                }
            }
        }
    });
})();
</script>