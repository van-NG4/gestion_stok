<?php
include 'connexion.php';

function getRapportVentes($date_debut = null, $date_fin = null) {
    $conditions = [];
    $params = [];
    
    if ($date_debut) {
        $conditions[] = "DATE(v.date_vente) >= ?";
        $params[] = $date_debut;
    }
    
    if ($date_fin) {
        $conditions[] = "DATE(v.date_vente) <= ?";
        $params[] = $date_fin;
    }
    
    $where = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";
    
    $sql = "SELECT 
                DATE(v.date_vente) as date_vente,
                COUNT(v.id) as nb_ventes,
                SUM(v.prix) as ca_jour,
                SUM(v.quantite) as quantite_vendue
            FROM vente v 
            $where
            GROUP BY DATE(v.date_vente)
            ORDER BY date_vente DESC";
    
    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute($params);
    return $req->fetchAll();
}

function getRapportArticles($date_debut = null, $date_fin = null) {
    $conditions = [];
    $params = [];
    
    if ($date_debut) {
        $conditions[] = "DATE(v.date_vente) >= ?";
        $params[] = $date_debut;
    }
    
    if ($date_fin) {
        $conditions[] = "DATE(v.date_vente) <= ?";
        $params[] = $date_fin;
    }
    
    $where = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";
    
    $sql = "SELECT 
                a.nom_article,
                c.libelle_categorie,
                SUM(v.quantite) as quantite_totale,
                SUM(v.prix) as ca_total,
                COUNT(v.id) as nb_ventes,
                AVG(v.prix) as prix_moyen
            FROM vente v 
            JOIN article a ON v.id_article = a.id
            JOIN categorie_article c ON a.id_categorie = c.id
            $where
            GROUP BY a.id, a.nom_article, c.libelle_categorie
            ORDER BY ca_total DESC";
    
    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute($params);
    return $req->fetchAll();
}

function getRapportClients($date_debut = null, $date_fin = null) {
    $conditions = [];
    $params = [];
    
    if ($date_debut) {
        $conditions[] = "DATE(v.date_vente) >= ?";
        $params[] = $date_debut;
    }
    
    if ($date_fin) {
        $conditions[] = "DATE(v.date_vente) <= ?";
        $params[] = $date_fin;
    }
    
    $where = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";
    
    $sql = "SELECT 
                c.nom,
                c.prenom,
                COUNT(v.id) as nb_achats,
                SUM(v.prix) as total_depense,
                AVG(v.prix) as panier_moyen
            FROM vente v 
            JOIN client c ON v.id_client = c.id
            $where
            GROUP BY c.id, c.nom, c.prenom
            ORDER BY total_depense DESC";
    
    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute($params);
    return $req->fetchAll();
}

function getStatistiquesGenerales($date_debut = null, $date_fin = null) {
    $conditions = [];
    $params = [];
    
    if ($date_debut) {
        $conditions[] = "DATE(v.date_vente) >= ?";
        $params[] = $date_debut;
    }
    
    if ($date_fin) {
        $conditions[] = "DATE(v.date_vente) <= ?";
        $params[] = $date_fin;
    }
    
    $where = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";
    
    $sql = "SELECT 
                COUNT(DISTINCT v.id) as nb_ventes,
                COUNT(DISTINCT v.id_client) as nb_clients,
                COUNT(DISTINCT v.id_article) as nb_articles_vendus,
                SUM(v.prix) as ca_total,
                AVG(v.prix) as panier_moyen
            FROM vente v 
            $where";
    
    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute($params);
    return $req->fetch();
}
?>
