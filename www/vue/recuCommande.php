<?php
include 'entete.php';

if (!empty($_GET['id'])) {
    $commande = getCommande($_GET['id']);
}

?>
<div class="home-content">

    <div class="hidden-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <a href="commande.php" class="btn-sm btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class='bx bx-left-arrow-alt'></i> Retour aux commandes
        </a>
        <button class="btn-sm btn-primary" id="btnPrint" style="display: inline-flex; align-items: center; gap: 8px;"> 
            <i class='bx bx-printer'></i> Imprimer le reçu
        </button>
    </div>

    <div class="page card" style="max-width: 800px; margin: 0 auto; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <div style="display: flex; justify-content: space-between; border-bottom: 2px solid var(--primary); padding-bottom: 20px; margin-bottom: 30px;">
            <div>
                <h1 style="color: var(--primary); margin: 0; font-size: 28px;">REÇU DE COMMANDE</h1>
                <p style="color: var(--gray); margin: 5px 0 0 0;">Gestion de Stock - NG Stock</p>
            </div>
            <div style="text-align: right;">
                <p style="margin: 0; font-weight: 700;">N° Commande : #<?= htmlspecialchars($commande['id']) ?></p>
                <p style="margin: 5px 0 0 0; color: var(--gray);">Date : <?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px;">
            <div>
                <h3 style="font-size: 14px; text-transform: uppercase; color: var(--gray); margin-bottom: 12px; letter-spacing: 1px;">Fournisseur</h3>
                <div style="background: var(--bg-2); padding: 15px; border-radius: 8px;">
                    <strong style="display: block; font-size: 16px; margin-bottom: 4px;"><?= htmlspecialchars($commande['nom'] . " " . $commande['prenom']) ?></strong>
                    <p style="margin: 0; color: var(--text-2); font-size: 14px;"><i class='bx bx-phone' style="margin-right: 6px;"></i><?= htmlspecialchars($commande['telephone']) ?></p>
                    <p style="margin: 4px 0 0 0; color: var(--text-2); font-size: 14px;"><i class='bx bx-map-pin' style="margin-right: 6px;"></i><?= htmlspecialchars($commande['adresse']) ?></p>
                </div>
            </div>
            <div style="text-align: right;">
                <h3 style="font-size: 14px; text-transform: uppercase; color: var(--gray); margin-bottom: 12px; letter-spacing: 1px;">Info Livraison</h3>
                <div style="padding: 15px;">
                    <p style="margin: 0; font-size: 14px;"><strong>Statut :</strong> <span style="color: var(--success);">Réceptionnée</span></p>
                    <p style="margin: 4px 0 0 0; font-size: 14px;"><strong>Type :</strong> Commande Fournisseur</p>
                </div>
            </div>
        </div>
        
        <table class="mtable" style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
            <thead>
                <tr style="background: var(--primary); color: white;">
                    <th style="padding: 12px; text-align: left; border-radius: 8px 0 0 0;">Désignation</th>
                    <th style="padding: 12px; text-align: center;">Quantité</th>
                    <th style="padding: 12px; text-align: right;">Prix Unitaire</th>
                    <th style="padding: 12px; text-align: right; border-radius: 0 8px 0 0;">Total HT</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 15px; border-bottom: 1px solid var(--border-light);">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; background: var(--bg-2); border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                <i class='bx bx-box' style="color: var(--primary);"></i>
                            </div>
                            <strong><?= htmlspecialchars($commande['nom_article']) ?></strong>
                        </div>
                    </td>
                    <td style="padding: 15px; border-bottom: 1px solid var(--border-light); text-align: center;"><?= number_format($commande['quantite'], 0, ',', ' ') ?></td>
                    <td style="padding: 15px; border-bottom: 1px solid var(--border-light); text-align: right;"><?= number_format($commande['prix_unitaire'], 0, ',', ' ') ?> F</td>
                    <td style="padding: 15px; border-bottom: 1px solid var(--border-light); text-align: right;"><strong><?= number_format($commande['prix'], 0, ',', ' ') ?> F</strong></td>
                </tr>
            </tbody>
        </table>

        <div style="display: flex; justify-content: flex-end;">
            <div style="width: 300px;">
                <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border-light);">
                    <span style="color: var(--gray);">Sous-total</span>
                    <span><?= number_format($commande['prix'], 0, ',', ' ') ?> F</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 15px 0; font-size: 20px; font-weight: 800; color: var(--primary);">
                    <span>TOTAL</span>
                    <span><?= number_format($commande['prix'], 0, ',', ' ') ?> F</span>
                </div>
            </div>
        </div>

        <div style="margin-top: 60px; padding-top: 20px; border-top: 1px dashed var(--border-light); text-align: center; color: var(--gray); font-size: 13px;">
            <p>Ce document est une preuve d'achat auprès du fournisseur mentionné ci-dessus.</p>
            <p style="margin-top: 5px;">Généré par NG Stock - <?= date('d/m/Y H:i') ?></p>
        </div>
    </div>
</div>
</section>

<?php
include 'pied.php';
?>
<script>
    document.querySelector('#btnPrint').addEventListener("click", () => {
        window.print();
    });
</script>

<style>
@media print {
    .hidden-print, .sidebar, .header {
        display: none !important;
    }
    .home-section {
        left: 0 !important;
        width: 100% !important;
    }
    .page {
        box-shadow: none !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    body {
        background: white !important;
    }
}
</style>
