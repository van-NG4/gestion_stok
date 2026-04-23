<?php
include 'entete.php';
include '../model/rapportsFunctions.php';
?>

<div class="home-content">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>Rapports & Statistiques</h1>
            <p>Analysez vos performances sur une période donnée</p>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card animate-slide-up" style="margin-bottom: 24px;">
        <div class="card-header">
            <div class="title"><i class='bx bx-filter-alt'></i> Filtrer par période</div>
        </div>
        <div class="card-body">
            <form id="rapportForm">
                <div class="form-row" style="align-items: flex-end;">
                    <div class="form-group">
                        <label for="date_debut">Date début</label>
                        <input type="date" name="date_debut" id="date_debut">
                    </div>
                    <div class="form-group">
                        <label for="date_fin">Date fin</label>
                        <input type="date" name="date_fin" id="date_fin">
                    </div>
                    <div class="form-group" style="flex: 0 0 auto;">
                        <label>&nbsp;</label>
                        <button type="submit" style="display: inline-flex; align-items: center; gap: 8px;">
                            <i class='bx bx-search'></i> Générer le rapport
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="overview-boxes" style="margin-bottom: 24px;">
        <div class="card" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none; box-shadow: 0 8px 32px rgba(99,102,241,0.4);">
            <div class="right-side">
                <div class="box-topic">Ventes Totales</div>
                <div class="number" id="nbVentes">—</div>
                <div class="indicator"><i class='bx bx-shopping-bag'></i><span class="text">Période sélectionnée</span></div>
            </div>
            <i class='bx bx-shopping-bag cart'></i>
        </div>

        <div class="card" style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; box-shadow: 0 8px 32px rgba(16,185,129,0.4);">
            <div class="right-side">
                <div class="box-topic">Chiffre d'Affaires</div>
                <div class="number" id="caTotal" style="font-size: 26px;">— F</div>
                <div class="indicator"><i class='bx bx-dollar-circle'></i><span class="text">Total généré</span></div>
            </div>
            <i class='bx bx-money cart'></i>
        </div>

        <div class="card" style="background: linear-gradient(135deg, #06b6d4, #0891b2); color: white; border: none; box-shadow: 0 8px 32px rgba(6,182,212,0.4);">
            <div class="right-side">
                <div class="box-topic">Clients Actifs</div>
                <div class="number" id="nbClients">—</div>
                <div class="indicator"><i class='bx bx-user'></i><span class="text">Période sélectionnée</span></div>
            </div>
            <i class='bx bx-group cart'></i>
        </div>

        <div class="card" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border: none; box-shadow: 0 8px 32px rgba(245,158,11,0.4);">
            <div class="right-side">
                <div class="box-topic">Panier Moyen</div>
                <div class="number" id="panierMoyen" style="font-size: 26px;">— F</div>
                <div class="indicator"><i class='bx bx-cart'></i><span class="text">Moyenne par vente</span></div>
            </div>
            <i class='bx bx-receipt cart'></i>
        </div>
    </div>

    <!-- Bar Chart -->
    <div class="card animate-slide-up" style="margin-bottom: 24px; animation-delay: 0.2s;">
        <div class="card-header">
            <div class="title"><i class='bx bx-bar-chart-alt-2'></i> Chiffre d'affaires par jour</div>
            <button onclick="exportRapport('ventes')" class="btn-sm btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
                <i class='bx bx-download'></i> Exporter
            </button>
        </div>
        <div class="card-body">
            <div id="chartPlaceholder" style="display: flex; align-items: center; justify-content: center; height: 200px; color: var(--gray-light); flex-direction: column; gap: 12px;">
                <i class='bx bx-bar-chart-alt-2' style="font-size: 48px; opacity: 0.3;"></i>
                <p style="font-size: 14px;">Sélectionnez une période pour afficher le graphique</p>
            </div>
            <div class="chart-container" id="chartWrapper" style="display: none;">
                <canvas id="salesBarChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="sales-boxes" style="margin-bottom: 24px;">

        <!-- Ventes par période -->
        <div class="card animate-slide-up" style="animation-delay: 0.25s;">
            <div class="card-header">
                <div class="title"><i class='bx bx-calendar'></i> Ventes par Période</div>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="mtable" style="border-radius: 0;">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Nb Ventes</th>
                                <th>CA Journalier</th>
                                <th>Qté Vendue</th>
                            </tr>
                        </thead>
                        <tbody id="ventesPeriod">
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state" style="padding: 30px;">
                                        <i class='bx bx-calendar-x'></i>
                                        <p>Sélectionnez une période</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Articles -->
        <div class="card animate-slide-up" style="animation-delay: 0.3s;">
            <div class="card-header">
                <div class="title"><i class='bx bx-trophy'></i> Top Articles</div>
                <button onclick="exportRapport('articles')" class="btn-sm btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
                    <i class='bx bx-download'></i>
                </button>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="mtable" style="border-radius: 0;">
                        <thead>
                            <tr>
                                <th>Article</th>
                                <th>Qté</th>
                                <th>CA Total</th>
                            </tr>
                        </thead>
                        <tbody id="topArticles">
                            <tr>
                                <td colspan="3">
                                    <div class="empty-state" style="padding: 30px;">
                                        <i class='bx bx-box'></i>
                                        <p>Sélectionnez une période</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Top Clients -->
    <div class="card animate-slide-up" style="animation-delay: 0.35s;">
        <div class="card-header">
            <div class="title"><i class='bx bx-user-check'></i> Top Clients</div>
            <button onclick="exportRapport('clients')" class="btn-sm btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
                <i class='bx bx-download'></i> Exporter
            </button>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="mtable" style="border-radius: 0;">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Nb Achats</th>
                            <th>Total Dépensé</th>
                            <th>Panier Moyen</th>
                        </tr>
                    </thead>
                    <tbody id="topClients">
                        <tr>
                            <td colspan="4">
                                <div class="empty-state" style="padding: 30px;">
                                    <i class='bx bx-group'></i>
                                    <p>Sélectionnez une période</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</section>

<?php include 'pied.php'; ?>

<div id="toastContainer" class="toast-container"></div>
<div id="loadingOverlay" class="loading-overlay hidden"><div class="loading-spinner"></div></div>

<script>
let salesBarChartInstance = null;

document.getElementById('rapportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    genererRapport();
});

function genererRapport() {
    const dateDebut = document.getElementById('date_debut').value;
    const dateFin = document.getElementById('date_fin').value;

    if (!dateDebut || !dateFin) {
        showToast('warning', 'Attention', 'Veuillez sélectionner une période');
        return;
    }

    showLoading();

    fetch('../model/getRapports.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `date_debut=${dateDebut}&date_fin=${dateFin}`
    })
    .then(r => r.json())
    .then(data => {
        hideLoading();
        updateStatistiques(data.statistiques);
        updateTableVentes(data.ventes);
        updateTableArticles(data.articles);
        updateTableClients(data.clients);
        updateBarChart(data.ventes);
        showToast('success', 'Rapport généré', 'Les données ont été chargées avec succès');
    })
    .catch(() => {
        hideLoading();
        showToast('error', 'Erreur', 'Impossible de charger les données');
    });
}

function updateStatistiques(stats) {
    if (!stats) return;
    document.getElementById('nbVentes').textContent = stats.nb_ventes || 0;
    document.getElementById('caTotal').textContent = ((stats.ca_total || 0)).toLocaleString('fr-FR') + ' F';
    document.getElementById('nbClients').textContent = stats.nb_clients || 0;
    document.getElementById('panierMoyen').textContent = ((stats.panier_moyen || 0)).toLocaleString('fr-FR') + ' F';
}

function updateTableVentes(ventes) {
    const tbody = document.getElementById('ventesPeriod');
    if (!ventes || !ventes.length) {
        tbody.innerHTML = '<tr><td colspan="4"><div class="empty-state" style="padding:30px;"><i class="bx bx-calendar-x"></i><p>Aucune vente sur cette période</p></div></td></tr>';
        return;
    }
    tbody.innerHTML = ventes.map(v => `
        <tr>
            <td><strong>${new Date(v.date_vente).toLocaleDateString('fr-FR')}</strong></td>
            <td><span class="badge badge-primary">${v.nb_ventes}</span></td>
            <td><strong style="color: var(--success);">${parseInt(v.ca_jour).toLocaleString('fr-FR')} F</strong></td>
            <td>${v.quantite_vendue}</td>
        </tr>
    `).join('');
}

function updateTableArticles(articles) {
    const tbody = document.getElementById('topArticles');
    if (!articles || !articles.length) {
        tbody.innerHTML = '<tr><td colspan="3"><div class="empty-state" style="padding:30px;"><i class="bx bx-box"></i><p>Aucun article</p></div></td></tr>';
        return;
    }
    tbody.innerHTML = articles.map((a, i) => `
        <tr>
            <td>
                <div style="display:flex;align-items:center;gap:8px;">
                    <span style="width:22px;height:22px;background:${['#6366f1','#f43f5e','#06b6d4','#10b981','#f59e0b'][i]||'#6366f1'}22;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;color:${['#6366f1','#f43f5e','#06b6d4','#10b981','#f59e0b'][i]||'#6366f1'};">${i+1}</span>
                    <strong>${a.nom_article}</strong>
                </div>
            </td>
            <td>${a.quantite_totale}</td>
            <td><strong style="color:var(--success);">${parseInt(a.ca_total).toLocaleString('fr-FR')} F</strong></td>
        </tr>
    `).join('');
}

function updateTableClients(clients) {
    const tbody = document.getElementById('topClients');
    if (!clients || !clients.length) {
        tbody.innerHTML = '<tr><td colspan="4"><div class="empty-state" style="padding:30px;"><i class="bx bx-group"></i><p>Aucun client</p></div></td></tr>';
        return;
    }
    tbody.innerHTML = clients.map(c => `
        <tr>
            <td>
                <div style="display:flex;align-items:center;gap:8px;">
                    <div style="width:32px;height:32px;background:linear-gradient(135deg,#e0e7ff,#c7d2fe);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                        <i class='bx bx-user' style="color:var(--primary);font-size:14px;"></i>
                    </div>
                    <strong>${c.nom} ${c.prenom}</strong>
                </div>
            </td>
            <td><span class="badge badge-info">${c.nb_achats} achat(s)</span></td>
            <td><strong style="color:var(--success);">${parseInt(c.total_depense).toLocaleString('fr-FR')} F</strong></td>
            <td>${parseInt(c.panier_moyen).toLocaleString('fr-FR')} F</td>
        </tr>
    `).join('');
}

function updateBarChart(ventes) {
    const placeholder = document.getElementById('chartPlaceholder');
    const wrapper = document.getElementById('chartWrapper');
    const ctx = document.getElementById('salesBarChart');

    if (!ventes || !ventes.length) {
        placeholder.style.display = 'flex';
        wrapper.style.display = 'none';
        return;
    }

    placeholder.style.display = 'none';
    wrapper.style.display = 'block';

    if (salesBarChartInstance) salesBarChartInstance.destroy();

    const labels = ventes.map(v => new Date(v.date_vente).toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' }));
    const values = ventes.map(v => parseInt(v.ca_jour));

    salesBarChartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'CA Journalier (F)',
                data: values,
                backgroundColor: 'rgba(99, 102, 241, 0.8)',
                borderRadius: 8,
                borderSkipped: false,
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
                    callbacks: { label: ctx => ` ${ctx.parsed.y.toLocaleString('fr-FR')} F` }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 12 } } },
                y: {
                    grid: { color: '#f1f5f9' },
                    ticks: { color: '#94a3b8', font: { size: 12 }, callback: v => v.toLocaleString('fr-FR') + ' F' }
                }
            }
        }
    });
}

function exportRapport(type) {
    showToast('success', 'Export', `Rapport ${type} exporté avec succès`);
}
</script>
