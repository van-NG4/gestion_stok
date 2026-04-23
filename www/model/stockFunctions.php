<?php
include 'connexion.php';

function getStockAlerts($limit = 10) {
    $sql = "SELECT a.id, nom_article, quantite, poids_carton,
            10 as seuil_alerte, 
            CASE WHEN quantite <= 5 THEN 'critique'
                 WHEN quantite <= 10 THEN 'faible'
                 ELSE 'normal' END as statut_stock
            FROM article a 
            WHERE quantite <= 10 
            ORDER BY quantite ASC 
            LIMIT ?";
    
    $req = $GLOBALS['connexion']->prepare($sql);
    $req->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $req->execute();
    return $req->fetchAll();
}

function getMouvementsStock($id_article = null, $date_debut = null, $date_fin = null) {
    $conditions = [];
    $params = [];
    
    if ($id_article) {
        $conditions[] = "id_article = ?";
        $params[] = $id_article;
    }
    
    if ($date_debut) {
        $conditions[] = "date_mouvement >= ?";
        $params[] = $date_debut;
    }
    
    if ($date_fin) {
        $conditions[] = "date_mouvement <= ?";
        $params[] = $date_fin;
    }
    
    $where = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";
    
    $sql = "SELECT * FROM mouvement_stock $where ORDER BY date_mouvement DESC";
    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute($params);
    return $req->fetchAll();
}

function addMouvementStock($id_article, $type_mouvement, $quantite, $motif = '', $id_user = null) {
    $sql = "INSERT INTO mouvement_stock (id_article, type_mouvement, quantite, motif, id_user, date_mouvement) 
            VALUES (?, ?, ?, ?, ?, NOW())";
    $req = $GLOBALS['connexion']->prepare($sql);
    return $req->execute(array($id_article, $type_mouvement, $quantite, $motif, $id_user));
}

function updateStockAfterMouvement($id_article, $quantite, $type_mouvement) {
    if ($type_mouvement == 'entree') {
        $sql = "UPDATE article SET quantite = quantite + ? WHERE id = ?";
    } else {
        $sql = "UPDATE article SET quantite = quantite - ? WHERE id = ? AND quantite >= ?";
    }
    
    $req = $GLOBALS['connexion']->prepare($sql);
    return $req->execute(array($quantite, $id_article, $quantite));
}

function getRapportStock($date_debut = null, $date_fin = null) {
    $conditions = [];
    $params = [];
    
    if ($date_debut) {
        $conditions[] = "date_mouvement >= ?";
        $params[] = $date_debut;
    }
    
    if ($date_fin) {
        $conditions[] = "date_mouvement <= ?";
        $params[] = $date_fin;
    }
    
    $where = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";
    
    $sql = "SELECT a.nom_article, a.poids_carton,
                   SUM(CASE WHEN ms.type_mouvement = 'entree' THEN ms.quantite ELSE 0 END) as total_entrees,
                   SUM(CASE WHEN ms.type_mouvement = 'sortie' THEN ms.quantite ELSE 0 END) as total_sorties,
                   a.quantite as stock_actuel
            FROM article a 
            LEFT JOIN mouvement_stock ms ON a.id = ms.id_article
            $where
            GROUP BY a.id, a.nom_article
            ORDER BY a.nom_article";
    
    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute($params);
    return $req->fetchAll();
}
?>
