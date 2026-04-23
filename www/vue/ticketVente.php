<?php
// Version: 1.1 - Fixed Paths
include __DIR__ . '/../model/connexion.php';
include_once __DIR__ . '/../model/function.php';

$ids = $_GET['ids'] ?? '';
$idsArray = explode(',', $ids);

if (empty($idsArray[0])) {
    die("Aucune vente sélectionnée");
}

$ventes = [];
$total = 0;
foreach ($idsArray as $id) {
    if (empty($id)) continue;
    $v = getVente($id);
    if ($v) {
        $ventes[] = $v;
        $total += $v['prix'];
    }
}

if (empty($ventes)) {
    die("Ventes introuvables");
}

$client = [
    'nom' => $ventes[0]['nom'],
    'prenom' => $ventes[0]['prenom'],
    'telephone' => $ventes[0]['telephone'],
    'adresse' => $ventes[0]['adresse']
];
$date = $ventes[0]['date_vente'];
$mode_paiement = $ventes[0]['mode_paiement'] ?? 'Espèces';
$vendeur = !empty($ventes[0]['nom_vendeur']) ? ($ventes[0]['prenom_vendeur'] . ' ' . $ventes[0]['nom_vendeur']) : 'Admin';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de Caisse - GSTOCK</title>
    <style>
        @page { size: 80mm auto; margin: 0; }
        body { 
            font-family: 'Courier New', Courier, monospace; 
            width: 72mm; /* Effective printable area for 80mm paper */
            margin: 0 auto; 
            padding: 5mm; 
            font-size: 12px; 
            line-height: 1.4;
            color: #000;
        }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .logo { font-size: 20px; font-weight: bold; margin-bottom: 5px; }
        .shop-info { font-size: 11px; }
        
        .txn-info { margin-bottom: 10px; border-bottom: 1px dashed #000; padding-bottom: 5px; }
        .txn-info p { margin: 2px 0; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th { text-align: left; border-bottom: 1px solid #000; font-size: 11px; }
        td { padding: 4px 0; vertical-align: top; }
        
        .totals { margin-top: 10px; border-top: 2px solid #000; padding-top: 5px; }
        .total-row { display: flex; justify-content: space-between; font-weight: bold; font-size: 16px; margin-bottom: 5px; }
        .payment-row { display: flex; justify-content: space-between; font-size: 11px; margin-bottom: 10px; }
        
        .footer { text-align: center; margin-top: 20px; font-size: 11px; font-style: italic; }
        .print-btn { 
            background: #4f46e5; color: white; border: none; padding: 10px 20px; 
            border-radius: 5px; cursor: pointer; margin-bottom: 20px; font-weight: bold;
        }
        
        @media print { 
            .no-print { display: none; } 
            body { width: 100%; padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="text-align: center; padding: 20px;">
        <button onclick="window.print()" class="print-btn">IMPRIMER</button>
        <button onclick="window.close()" class="print-btn" style="background: #94a3b8;">FERMER</button>
    </div>

    <div class="header">
        <div class="logo">GSTOCK</div>
        <div class="shop-info">
            Expert en Gestion de Stock<br>
            Soproji, Bazzaville<br>
            Contact: +242 06 113 45 71
        </div>
    </div>

    <div class="txn-info">
        <p><strong>Date:</strong> <?= date('d/m/Y', strtotime($date)) ?> <strong>Heure:</strong> <?= date('H:i', strtotime($date)) ?></p>
        <p><strong>Vendeur:</strong> <?= htmlspecialchars($vendeur) ?></p>
        <p><strong>Ticket #:</strong> <?= $ventes[0]['id'] . '-' . time() ?></p>
        <p><strong>Client:</strong> <?= htmlspecialchars($client['nom'] . ' ' . $client['prenom']) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50%;">Article</th>
                <th style="width: 15%; text-align: center;">Qté</th>
                <th style="width: 35%; text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ventes as $v): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($v['nom_article']) ?><br>
                    <small>@ <?= number_format($v['prix_unitaire'], 0, ',', ' ') ?> F</small>
                </td>
                <td style="text-align: center;"><?= $v['quantite'] ?></td>
                <td style="text-align: right;"><?= number_format($v['prix'], 0, ',', ' ') ?> F</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="totals">
        <div class="total-row">
            <span>TOTAL:</span>
            <span><?= number_format($total, 0, ',', ' ') ?> F</span>
        </div>
        <div class="payment-row">
            <span>Mode Paiement:</span>
            <span><?= htmlspecialchars($mode_paiement) ?></span>
        </div>
    </div>

    <div class="footer">
        <p>Merci de votre visite !</p>
        <p>Les marchandises vendues ne sont ni reprises ni échangées.</p>
        <p>À bientôt chez GSTOCK</p>
    </div>
</body>
</html>
