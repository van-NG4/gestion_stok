<?php
include 'connexion.php';
include_once "function.php";

$cart = $_POST['cart'] ?? []; // Expected format: Array of ['id_article', 'quantite', 'prix']
$id_client = $_POST['id_client'] ?? null;
$mode_paiement = $_POST['mode_paiement'] ?? 'Espèces';
$id_vendeur = $_SESSION['id_user'] ?? $_SESSION['id'] ?? null;

if (empty($cart) && !empty($_POST['id_article'])) {
    // Legacy support for single item form
    $cart = [[
        'id_article' => $_POST['id_article'],
        'quantite' => $_POST['quantite'],
        'prix' => $_POST['prix']
    ]];
}

if (!empty($cart) && !empty($id_client)) {
    $ids_crees = [];
    $connexion->beginTransaction();

    try {
        foreach ($cart as $item) {
            $id_article = $item['id_article'];
            $quantite = $item['quantite'];
            $prix = $item['prix'];

            $article = getArticle($id_article);

            if (empty($article) || !is_array($article)) {
                throw new Exception("Article introuvable (ID: $id_article)");
            }

            if ($quantite > $article['quantite']) {
                throw new Exception("Stock insuffisant pour " . $article['nom_article']);
            }

            // Insert Sale
            $sql = "INSERT INTO vente(id_article, id_client, quantite, prix, date_vente, mode_paiement, id_vendeur) VALUES(?, ?, ?, ?, NOW(), ?, ?)";
            $req = $connexion->prepare($sql);
            $req->execute([$id_article, $id_client, $quantite, $prix, $mode_paiement, $id_vendeur]);
            $ids_crees[] = $connexion->lastInsertId();

            // Update Stock
            $sql = "UPDATE article SET quantite = quantite - ? WHERE id = ?";
            $req = $connexion->prepare($sql);
            $req->execute([$quantite, $id_article]);
        }

        $connexion->commit();
        $_SESSION['message']['text'] = "Vente effectuée avec succès";
        $_SESSION['message']['type'] = "success";
        
        // Return IDs for ticket printing in a meta field if it's an AJAX request, or just use session
        $_SESSION['last_vente_ids'] = implode(',', $ids_crees);

    } catch (Exception $e) {
        $connexion->rollBack();
        $_SESSION['message']['text'] = "Erreur: " . $e->getMessage();
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Informations manquantes pour la vente";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../vue/vente.php');