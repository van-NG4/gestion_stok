<?php
$session_path = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'sessions';
if (!is_dir($session_path)) {
    mkdir($session_path, 0777, true);
}
session_save_path($session_path);

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

$nom_serveur = "127.0.0.1";
$nom_base_de_donne = "gestion_stock";
$utilisateur = "root";
$motpass = "";

try {
    $connexion = new PDO("mysql:host=$nom_serveur;dbname=$nom_base_de_donne", $utilisateur, $motpass);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Auto-repair mechanism for missing tables
    $tables = [
        "utilisateurs" => "CREATE TABLE IF NOT EXISTS `utilisateurs` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `nom` varchar(50) NOT NULL,
            `prenom` varchar(50) NOT NULL,
            `email` varchar(100) NOT NULL,
            `password` varchar(255) NOT NULL,
            `role` enum('admin','manager','utilisateur') NOT NULL DEFAULT 'utilisateur',
            `statut` enum('actif','inactif') NOT NULL DEFAULT 'actif',
            `date_creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`), UNIQUE KEY `email` (`email`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        
        "activity_log" => "CREATE TABLE IF NOT EXISTS `activity_log` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `id_user` int(11) NOT NULL,
            `action` varchar(100) NOT NULL,
            `details` text DEFAULT NULL,
            `date_action` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "mouvement_stock" => "CREATE TABLE IF NOT EXISTS `mouvement_stock` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `id_article` int(11) NOT NULL,
            `type_mouvement` enum('entree','sortie') NOT NULL,
            `quantite` int(11) NOT NULL,
            `motif` varchar(255) DEFAULT NULL,
            `id_user` int(11) DEFAULT NULL,
            `date_mouvement` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "devis" => "CREATE TABLE IF NOT EXISTS `devis` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `id_client` int(11) NOT NULL,
            `date_creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `validite` date NOT NULL,
            `statut` enum('en_attente','converti') NOT NULL DEFAULT 'en_attente',
            PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "devis_articles" => "CREATE TABLE IF NOT EXISTS `devis_articles` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `id_devis` int(11) NOT NULL,
            `id_article` int(11) NOT NULL,
            `quantite` int(11) NOT NULL,
            `prix_unitaire` int(11) NOT NULL,
            PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "facture" => "CREATE TABLE IF NOT EXISTS `facture` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `id_devis` int(11) NOT NULL,
            `id_client` int(11) NOT NULL,
            `date_emission` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `statut` varchar(20) NOT NULL DEFAULT 'en_attente',
            PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    ];

    foreach ($tables as $name => $sql) {
        $connexion->exec($sql);
    }

    // Add poids_carton to article if not exists
    try {
        $connexion->exec("ALTER TABLE `article` ADD COLUMN `poids_carton` INT NOT NULL DEFAULT 1 AFTER `id_categorie` ");
    } catch (Exception $e) {}

    // Add etat to vente if not exists
    try {
        $connexion->exec("ALTER TABLE `vente` ADD COLUMN `etat` INT NOT NULL DEFAULT 1 ");
    } catch (Exception $e) {}

    // Add mode_paiement and id_vendeur to vente
    try {
        $connexion->exec("ALTER TABLE `vente` ADD COLUMN `mode_paiement` VARCHAR(50) DEFAULT 'Espèces' ");
    } catch (Exception $e) {}

    // Add prix_achat and unite to article
    try {
        $connexion->exec("ALTER TABLE `article` ADD COLUMN `prix_achat` INT NOT NULL DEFAULT 0 AFTER `prix_unitaire` ");
    } catch (Exception $e) {}

    try {
        $connexion->exec("ALTER TABLE `article` ADD COLUMN `unite` VARCHAR(20) NOT NULL DEFAULT 'Kg' AFTER `quantite` ");
    } catch (Exception $e) {}

    // Add food-specific categories
    $food_categories = ['Épicerie', 'Boissons', 'Produits Frais', 'Conserves', 'Produits d\'entretien', 'Boulangerie'];
    foreach ($food_categories as $cat) {
        $check = $connexion->prepare("SELECT id FROM categorie_article WHERE libelle_categorie = ?");
        $check->execute([$cat]);
        if ($check->rowCount() == 0) {
            $connexion->prepare("INSERT INTO categorie_article (libelle_categorie) VALUES (?)")->execute([$cat]);
        }
    }


    // Ensure default admin user
    $checkAdmin = $connexion->query("SELECT COUNT(*) FROM utilisateurs WHERE email = 'admin@mail.com'")->fetchColumn();
    if ($checkAdmin == 0) {
        $pass = password_hash('admin', PASSWORD_DEFAULT);
        $connexion->exec("INSERT INTO utilisateurs (nom, prenom, email, password, role) VALUES ('Admin', 'System', 'admin@mail.com', '$pass', 'admin')");
    }

    return $connexion;
} catch (Exception $e) {
    die("Erreur de connexion/réparation : " . $e->getMessage());
}
