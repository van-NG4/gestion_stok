<?php
include 'connexion.php';

function createDevis($id_client, $articles, $validite = 30) {
    $sql = "INSERT INTO devis (id_client, date_creation, validite, statut) VALUES (?, NOW(), ?, 'en_attente')";
    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute(array($id_client, $validite));
    
    $id_devis = $GLOBALS['connexion']->lastInsertId();
    
    foreach ($articles as $article) {
        $sql = "INSERT INTO devis_articles (id_devis, id_article, quantite, prix_unitaire) VALUES (?, ?, ?, ?)";
        $req = $GLOBALS['connexion']->prepare($sql);
        $req->execute(array($id_devis, $article['id_article'], $article['quantite'], $article['prix_unitaire']));
    }
    
    return $id_devis;
}

function getDevis($id = null) {
    if ($id) {
        $sql = "SELECT d.*, c.nom, c.prenom FROM devis d JOIN client c ON d.id_client = c.id WHERE d.id = ?";
        $req = $GLOBALS['connexion']->prepare($sql);
        $req->execute(array($id));
        return $req->fetch();
    } else {
        $sql = "SELECT d.*, c.nom, c.prenom FROM devis d JOIN client c ON d.id_client = c.id ORDER BY d.date_creation DESC";
        $req = $GLOBALS['connexion']->prepare($sql);
        $req->execute();
        return $req->fetchAll();
    }
}

function convertDevisToFacture($id_devis) {
    $devis = getDevis($id_devis);
    if ($devis) {
        $sql = "INSERT INTO facture (id_devis, id_client, date_emission, statut) VALUES (?, ?, NOW(), 'en_attente')";
        $req = $GLOBALS['connexion']->prepare($sql);
        $req->execute(array($id_devis, $devis['id_client']));
        
        $sql = "UPDATE devis SET statut = 'converti' WHERE id = ?";
        $req = $GLOBALS['connexion']->prepare($sql);
        $req->execute(array($id_devis));
        
        return $GLOBALS['connexion']->lastInsertId();
    }
    return false;
}
?>
