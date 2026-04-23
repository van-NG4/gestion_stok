<?php
include 'connexion.php';

if (
    !empty($_GET['idCommande']) &&
    !empty($_GET['idArticle']) &&
    !empty($_GET['quantite'])
) {

    // On récupère la commande pour vérifier qu'elle existe
    $sql = "SELECT * FROM commande WHERE id = ?";
    $req = $connexion->prepare($sql);
    $req->execute(array($_GET['idCommande']));
    $commande = $req->fetch();

    if ($commande) {
        // 1. On diminue la quantité de l'article dans le stock (car la commande l'avait augmentée)
        $sql = "UPDATE article SET quantite = quantite - ? WHERE id = ?";
        $req = $connexion->prepare($sql);
        $req->execute(array($_GET['quantite'], $_GET['idArticle']));

        // 2. On supprime la commande
        $sql = "DELETE FROM commande WHERE id = ?";
        $req = $connexion->prepare($sql);
        $req->execute(array($_GET['idCommande']));

        if ($req->rowCount() != 0) {
            $_SESSION['message']['text'] = "Commande annulée avec succès";
            $_SESSION['message']['type'] = "success";
        } else {
            $_SESSION['message']['text'] = "Impossible d'annuler cette commande";
            $_SESSION['message']['type'] = "danger";
        }
    } else {
        $_SESSION['message']['text'] = "Commande non trouvée";
        $_SESSION['message']['type'] = "danger";
    }
}
header('Location: ../vue/commande.php');
