<?php
include 'connexion.php';

if (!empty($_GET['id'])) {
    $id = $_GET['id'];
    
    // First get the article to check if it exists and get image path
    $sql = "SELECT images FROM article WHERE id = ?";
    $req = $connexion->prepare($sql);
    $req->execute(array($id));
    $article = $req->fetch();
    
    if ($article) {
        try {
            // Delete the article image if it exists
            if (!empty($article['images']) && file_exists($article['images'])) {
                unlink($article['images']);
            }
            
            // Delete the article
            $sql = "DELETE FROM article WHERE id = ?";
            $req = $connexion->prepare($sql);
            
            if ($req->execute(array($id))) {
                $_SESSION['message']['text'] = "Article supprimé avec succès";
                $_SESSION['message']['type'] = "success";
            } else {
                $_SESSION['message']['text'] = "Une erreur s'est produite lors de la suppression de l'article";
                $_SESSION['message']['type'] = "danger";
            }
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                $_SESSION['message']['text'] = "Impossible de supprimer cet article car il est associé à des transactions (ventes ou commandes).";
            } else {
                $_SESSION['message']['text'] = "Erreur de base de données : " . $e->getMessage();
            }
            $_SESSION['message']['type'] = "danger";
        }
    } else {
        $_SESSION['message']['text'] = "Article non trouvé";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "ID de l'article non spécifié";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../vue/article.php');
?>
