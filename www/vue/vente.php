<?php
include 'entete.php';

$ventes = getVente();
$articles = getArticle();
$clients = getClient();

// KPI logic
$caTotal = 0; $venteJour = 0;
$today = date('Y-m-d');
if (is_array($ventes)) {
    foreach ($ventes as $v) {
        $caTotal += $v['prix'];
        if (date('Y-m-d', strtotime($v['date_vente'])) == $today) $venteJour++;
    }
}
?>

<div class="home-content">
    <div class="page-header" style="margin-bottom: 25px;">
        <div>
            <h1 style="font-size: 24px; font-weight: 800; color: var(--dark);">Terminal de Vente (POS)</h1>
            <p style="color: var(--gray); font-size: 14px;">Interface optimisée pour Chambre Froide</p>
        </div>
        <div style="display: flex; gap: 12px; align-items: center;">
            <div class="kpi-mini">
                <span class="label">Ventes du jour:</span>
                <span class="value"><?= $venteJour ?></span>
            </div>
            <?php if (!empty($_SESSION['last_vente_ids'])): ?>
            <button onclick="printLastTicket()" class="btn-sm" style="background: var(--accent-amber); color: white; border: none; display: flex; align-items: center; gap: 8px; box-shadow: var(--shadow-sm); padding: 10px 16px;">
                <i class='bx bx-printer'></i> Ticket Précédent
            </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="pos-container" style="display: grid; grid-template-columns: 1fr 400px; gap: 24px; height: calc(100vh - 200px); min-height: 600px;">
        
        <!-- Selection Area -->
        <div class="pos-selection card" style="display: flex; flex-direction: column; overflow: hidden; border-radius: 16px; border: 1px solid var(--border-light);">
            <div class="selection-header" style="padding: 20px; background: var(--bg); border-bottom: 1px solid var(--border-light); display: flex; gap: 15px; align-items: center;">
                <div class="search-box" style="flex: 1; position: relative;">
                    <i class='bx bx-search' style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--gray); font-size: 20px;"></i>
                    <input type="text" id="productSearch" placeholder="Rechercher un produit..." onkeyup="filterProducts()" 
                           style="width: 100%; padding: 12px 15px 12px 45px; border-radius: 12px; border: 1px solid var(--border); background: var(--bg-2); font-size: 15px;">
                </div>
                <div class="category-filter">
                    <select id="catFilter" onchange="filterProducts()" style="padding: 12px; border-radius: 12px; border: 1px solid var(--border); background: var(--bg-2);">
                        <option value="">Toutes Catégories</option>
                        <?php 
                        $cats = getCategorie();
                        foreach($cats as $c) echo "<option value='".strtolower($c['libelle_categorie'])."'>".$c['libelle_categorie']."</option>";
                        ?>
                    </select>
                </div>
            </div>

            <div class="product-grid-compact" id="productGrid" style="padding: 20px; flex: 1; overflow-y: auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; align-content: start; background: #f8fafc;">
                <?php foreach ($articles as $art): 
                    $isLow = $art['quantite'] <= 5;
                    $isOut = $art['quantite'] <= 0;
                    $cartons = floor($art['quantite'] / max(1, $art['poids_carton']));
                    $kgs = $art['quantite'] % max(1, $art['poids_carton']);
                ?>
                <div class="pos-card <?= $isOut ? 'out' : ($isLow ? 'low' : '') ?>" 
                     data-name="<?= strtolower(htmlspecialchars($art['nom_article'])) ?>" 
                     data-cat="<?= strtolower(htmlspecialchars($art['libelle_categorie'])) ?>"
                     data-price="<?= $art['prix_unitaire'] ?>"
                     data-stock="<?= $art['quantite'] ?>"
                     onclick="addToCart(<?= $art['id'] ?>, '<?= addslashes(htmlspecialchars($art['nom_article'])) ?>', <?= $art['prix_unitaire'] ?>, <?= $art['quantite'] ?>)">
                    
                    <div class="pos-card-content">
                        <div class="cat-tag"><?= htmlspecialchars($art['libelle_categorie']) ?></div>
                        <div class="title"><?= htmlspecialchars($art['nom_article']) ?></div>
                        <div class="stock-info">
                            <span class="cartons"><?= $cartons ?> Colis</span>
                            <?php if($kgs > 0): ?>+ <span class="kgs"><?= $kgs ?> Kg</span><?php endif; ?>
                        </div>
                        <div class="price-row">
                            <span class="price"><?= number_format($art['prix_unitaire'], 0, ',', ' ') ?> F/kg</span>
                            <span class="btn-add"><i class='bx bx-plus'></i></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Cart Area -->
        <div class="pos-cart-panel card" style="display: flex; flex-direction: column; overflow: hidden; border-radius: 16px; border: 1px solid var(--border-light); background: white; box-shadow: var(--shadow-lg);">
            <div class="cart-header" style="padding: 24px; background: var(--primary); color: white;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class='bx bx-shopping-bag' style="font-size: 28px;"></i>
                        <h2 style="font-size: 18px; font-weight: 700; margin: 0;">Panier Client</h2>
                    </div>
                    <span id="cartItemCount" class="badge" style="background: rgba(255,255,255,0.2); padding: 5px 12px; border-radius: 20px; font-size: 12px;">0 Articles</span>
                </div>
            </div>

            <div class="cart-container" id="cartItems" style="flex: 1; overflow-y: auto; padding: 20px;">
                <div class="empty-cart" style="text-align: center; padding-top: 60px; color: var(--gray-light);">
                    <i class='bx bx-cart-alt' style="font-size: 64px; margin-bottom: 15px; opacity: 0.3;"></i>
                    <p>Le panier est vide</p>
                </div>
            </div>

            <div class="cart-summary-panel" style="padding: 24px; background: #f1f5f9; border-top: 1px solid var(--border-light);">
                <form id="posForm" action="../model/ajoutVente.php" method="POST">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="font-size: 12px; font-weight: 700; color: var(--gray); text-transform: uppercase; display: block; margin-bottom: 8px;">Sélectionner Client <span style="color:var(--danger)">*</span></label>
                        <select name="id_client" id="id_client" required style="width: 100%; height: 50px; border-radius: 12px; border: 1px solid var(--border); padding: 0 15px; font-size: 15px; background: white;">
                            <?php foreach ($clients as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom'] . ' ' . $c['prenom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="font-size: 12px; font-weight: 700; color: var(--gray); text-transform: uppercase; display: block; margin-bottom: 8px;">Mode de Paiement <span style="color:var(--danger)">*</span></label>
                        <select name="mode_paiement" id="mode_paiement" required style="width: 100%; height: 50px; border-radius: 12px; border: 1px solid var(--border); padding: 0 15px; font-size: 15px; background: white;">
                            <option value="Espèces">Espèces</option>
                            <option value="Carte">Carte Bancaire / Mobile Money</option>
                            <option value="Virement">Virement</option>
                        </select>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 24px;">
                        <div style="display: flex; justify-content: space-between; color: var(--gray);">
                            <span>Sous-total:</span>
                            <span id="subtotal" style="font-weight: 600;">0 F</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-size: 24px; font-weight: 900; color: var(--primary);">
                            <span>TOTAL:</span>
                            <span id="grandtotal">0 F</span>
                        </div>
                    </div>

                    <div id="hiddenFields"></div>

                    <button type="submit" id="btnValidate" class="btn-primary" disabled style="width: 100%; height: 55px; border-radius: 14px; font-size: 16px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);">
                        <i class='bx bx-check-double' style="font-size: 20px; margin-right: 8px;"></i> VALIDER LA VENTE
                    </button>
                    
                    <button type="button" onclick="clearCart()" class="btn-text" style="width: 100%; margin-top: 15px; color: var(--gray); font-weight: 500; font-size: 14px; cursor: pointer;">
                        Vider le panier
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Collapsible History -->
    <div style="margin-top: 40px;">
        <details>
            <summary style="cursor: pointer; font-weight: 700; padding: 15px; background: var(--bg-2); border-radius: 12px; display: flex; align-items: center; gap: 10px; list-style: none;">
                <i class='bx bx-chevron-right'></i> Historique des 5 dernières ventes
            </summary>
            <div class="card" style="margin-top: 15px; border-radius: 12px; border: 1px solid var(--border-light); overflow: hidden;">
                <div class="table-responsive">
                    <table class="mtable">
                        <thead>
                            <tr>
                                <th>Date/Heure</th>
                                <th>Produit</th>
                                <th>Client</th>
                                <th>Masse Sale</th>
                                <th>Mt. Total</th>
                                <th>Paiement</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (is_array($ventes)): ?>
                                <?php foreach (array_slice($ventes, 0, 5) as $v): ?>
                                    <tr>
                                        <td><div style="font-size: 12px; font-weight: 600;"><?= date('d/m H:i', strtotime($v['date_vente'])) ?></div></td>
                                        <td><strong><?= htmlspecialchars($v['nom_article']) ?></strong></td>
                                        <td><?= htmlspecialchars($v['nom']) ?></td>
                                        <td><span class="badge badge-info"><?= $v['quantite'] ?> kg</span></td>
                                        <td><strong style="color: var(--success);"><?= number_format($v['prix'], 0, ',', ' ') ?> F</strong></td>
                                        <td><span class="badge" style="background: var(--bg-2); color: var(--gray);"><?= htmlspecialchars($v['mode_paiement'] ?? 'Espèces') ?></span></td>
                                        <td><a href="ticketVente.php?ids=<?= $v['id'] ?>" target="_blank" class="btn-sm"><i class='bx bx-printer'></i></a></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </details>
    </div>
</div>

<!-- Sale Success Modal -->
<div id="saleSuccessModal" class="modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(8px); z-index: 9999; align-items: center; justify-content: center;">
    <div class="modal-content card" style="width: 400px; padding: 40px; text-align: center; border-radius: 24px; animation: popIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);">
        <div style="width: 80px; height: 80px; background: var(--success-light); color: var(--success); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; font-size: 40px;">
            <i class='bx bx-check-double'></i>
        </div>
        <h2 style="font-size: 20px; font-weight: 800; margin-bottom: 8px; color: var(--dark);">Vente Confirmée !</h2>
        <p style="color: var(--gray); margin-bottom: 32px;">L'opération a été enregistrée avec succès.</p>
        
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <button onclick="printTicket()" class="btn-primary" style="height: 50px; font-weight: 700;">
                <i class='bx bx-printer'></i> Imprimer le Reçu
            </button>
            <button onclick="closeSuccessModal()" class="btn-success" style="height: 50px; font-weight: 700; background: var(--accent-emerald); border: none; color: white; border-radius: 12px;">
                <i class='bx bx-plus-circle'></i> Nouvelle Vente
            </button>
            <a href="dashboard.php" class="btn-text" style="height: 50px; display: flex; align-items: center; justify-content: center; gap: 8px; color: var(--gray); font-weight: 600; text-decoration: none;">
                <i class='bx bx-grid-alt'></i> Retour au Tableau de Bord
            </a>
        </div>
    </div>
</div>

<style>
@keyframes popIn {
    from { opacity: 0; transform: scale(0.9) translateY(20px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
.modal-overlay.show { display: flex !important; }
</style>

<style>
.pos-card {
    background: white; border: 1px solid var(--border-light); border-radius: 14px; 
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; position: relative;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}
.pos-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); border-color: var(--primary-light); }
.pos-card.active { border-color: var(--primary); background: var(--primary-light); }
.pos-card.low { border-left: 4px solid var(--warning); }
.pos-card.out { opacity: 0.6; filter: grayscale(1); cursor: not-allowed; border-left: 4px solid var(--danger); }
.pos-card-content { padding: 16px; display: flex; flex-direction: column; gap: 8px; }
.pos-card .cat-tag { font-size: 10px; font-weight: 700; text-transform: uppercase; color: var(--gray); letter-spacing: 0.5px; }
.pos-card .title { font-weight: 800; font-size: 15px; color: var(--dark); line-height: 1.25; min-height: 2.5em; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
.pos-card .stock-info { font-size: 12px; color: var(--gray); font-weight: 600; display: flex; align-items: center; gap: 4px; }
.pos-card .stock-info .cartons { color: var(--primary); font-weight: 800; }
.pos-card .price-row { display: flex; justify-content: space-between; align-items: center; margin-top: 4px; }
.pos-card .price { font-weight: 900; font-size: 16px; color: var(--success); }
.pos-card .btn-add { width: 32px; height: 32px; background: var(--bg-2); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 20px; border: 1px solid var(--border); transition: inherit; }
.pos-card:hover .btn-add { background: var(--primary); color: white; border-color: var(--primary); }

.pos-cart-panel .cart-item { padding: 15px; border-bottom: 1px solid #f1f5f9; display: flex; gap: 12px; align-items: center; animation: slideIn 0.3s ease; }
@keyframes slideIn { from { opacity: 0; transform: translateX(10px); } }
.cart-item-info { flex: 1; }
.cart-item-title { font-weight: 700; font-size: 14px; margin-bottom: 3px; }
.cart-item-price { font-size: 12px; color: var(--gray); }
.cart-controls { display: flex; align-items: center; gap: 10px; background: #f8fafc; padding: 5px; border-radius: 10px; border: 1px solid var(--border); }
.cart-qty-btn { width: 28px; height: 28px; border: none; background: white; border-radius: 8px; font-weight: 700; cursor: pointer; color: var(--primary); display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05); transition: all 0.2s; }
.cart-qty-btn:hover { background: var(--primary); color: white; }

.kpi-mini { background: #f1f5f9; padding: 8px 15px; border-radius: 30px; border: 1px solid var(--border); display: flex; gap: 8px; align-items: center; }
.kpi-mini .label { font-size: 12px; font-weight: 600; color: var(--gray); }
.kpi-mini .value { font-weight: 800; color: var(--dark); font-size: 15px; }

details summary::-webkit-details-marker { display: none; }
details summary i { transition: transform 0.2s; }
details[open] summary i { transform: rotate(90deg); }
</style>

<script>
let cart = [];

function filterProducts() {
    const search = document.getElementById('productSearch').value.toLowerCase();
    const cat = document.getElementById('catFilter').value.toLowerCase();
    const cards = document.querySelectorAll('.pos-card');
    
    cards.forEach(card => {
        const name = card.getAttribute('data-name');
        const cardCat = card.getAttribute('data-cat');
        const matchesSearch = name.includes(search);
        const matchesCat = cat === "" || cardCat === cat;
        
        card.style.display = (matchesSearch && matchesCat) ? 'flex' : 'none';
    });
}

function addToCart(id, name, price, stock) {
    if (stock <= 0) { showToast('Produit en rupture de stock', 'danger'); return; }
    const item = cart.find(i => i.id === id);
    if (item) {
        if (item.qty + 1 > stock) { showToast('Stock maximum atteint', 'warning'); return; }
        item.qty++;
    } else {
        cart.push({ id, name, price, qty: 1, stock });
    }
    updateCart();
}

function updateQty(id, delta) {
    const item = cart.find(i => i.id === id);
    if (item) {
        if (item.qty + delta <= 0) { 
            cart = cart.filter(i => i.id !== id); 
        } else if (item.qty + delta > item.stock) { 
            showToast('Stock max disponible est de ' + item.stock + ' kg', 'warning'); 
        } else { 
            item.qty += delta; 
        }
        updateCart();
    }
}

function clearCart() {
    if (cart.length > 0 && confirm('Voulez-vous vider le panier ?')) {
        cart = [];
        updateCart();
    }
}

function updateCart() {
    const container = document.getElementById('cartItems');
    const badge = document.getElementById('cartItemCount');
    const hiddenFields = document.getElementById('hiddenFields');
    const btnValidate = document.getElementById('btnValidate');
    const totalEl = document.getElementById('grandtotal');
    const subtotalEl = document.getElementById('subtotal');
    
    if (cart.length === 0) {
        container.innerHTML = '<div class="empty-cart"><i class="bx bx-cart-alt"></i><p>Le panier est vide</p></div>';
        badge.textContent = "0 Articles";
        btnValidate.disabled = true;
        totalEl.textContent = "0 F";
        subtotalEl.textContent = "0 F";
        hiddenFields.innerHTML = '';
        return;
    }

    let html = ''; let total = 0; let fields = '';
    cart.forEach((item, index) => {
        const t = item.price * item.qty;
        total += t;
        html += `<div class="cart-item">
            <div class="cart-item-info">
                <div class="cart-item-title">${item.name}</div>
                <div class="cart-item-price">${item.price.toLocaleString()} F/kg</div>
            </div>
            <div class="cart-controls">
                <button type="button" class="cart-qty-btn" onclick="updateQty(${item.id}, -1)"><i class="bx bx-minus"></i></button>
                <div style="width:30px; text-align:center; font-weight:800; color:var(--primary);">${item.qty} kg</div>
                <button type="button" class="cart-qty-btn" onclick="updateQty(${item.id}, 1)"><i class="bx bx-plus"></i></button>
            </div>
            <div style="font-weight:700; width:80px; text-align:right;">${t.toLocaleString()} F</div>
        </div>`;
        fields += `<input type="hidden" name="cart[${index}][id_article]" value="${item.id}">
                   <input type="hidden" name="cart[${index}][quantite]" value="${item.qty}">
                   <input type="hidden" name="cart[${index}][prix]" value="${t}">`;
    });

    container.innerHTML = html;
    badge.textContent = `${cart.length} Art.`;
    totalEl.textContent = `${total.toLocaleString()} F`;
    subtotalEl.textContent = `${total.toLocaleString()} F`;
    hiddenFields.innerHTML = fields;
    btnValidate.disabled = false;
}

window.onload = () => {
    <?php if (!empty($_SESSION['last_vente_ids'])): ?>
        showSuccessModal();
    <?php endif; ?>
}

function showSuccessModal() {
    document.getElementById('saleSuccessModal').classList.add('show');
}

function closeSuccessModal() {
    document.getElementById('saleSuccessModal').classList.remove('show');
    // Clear last_vente_ids from session via a background call or redirect
    window.location.href = 'vente.php';
}

function printTicket() {
    <?php if (!empty($_SESSION['last_vente_ids'])): ?>
        window.open('ticketVente.php?ids=<?= $_SESSION['last_vente_ids'] ?>', '_blank');
        closeSuccessModal();
    <?php endif; ?>
}

function showToast(msg, type) {
    const t = document.createElement('div');
    t.className = `toast ${type} show`;
    t.innerHTML = `<i class='bx ${type === 'success' ? 'bx-check-circle' : 'bx-error-circle'}'></i><span>${msg}</span>`;
    document.getElementById('toastContainer').appendChild(t);
    setTimeout(() => { t.remove(); }, 4000);
}
</script>

<?php include 'pied.php'; ?>