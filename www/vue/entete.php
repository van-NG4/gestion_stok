<?php
include_once '../model/connexion.php';
include_once '../model/function.php';

// Check authentication
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get stock alerts count for badge
$stockAlertsCount = 0;
try {
    if (function_exists('getStockAlerts')) {
        include_once '../model/stockFunctions.php';
        $stockAlertsCount = count(getStockAlerts());
    }
} catch (Exception $e) {}

$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = ucfirst(str_replace(".php", "", $currentPage));
?>
<!DOCTYPE html>
<html lang="fr" dir="ltr">

<head>
    <meta charset="UTF-8" />
    <title><?php echo $pageTitle; ?> Gestion_NG</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Application de gestion de stock et ventes D-CLIC" />

    <!-- Styles -->
    <link rel="stylesheet" href="../public/css/style.css" />

    <!-- Boxicons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📦</text></svg>">
</head>

<body>

    <!-- ===================== SIDEBAR ===================== -->
    <div class="sidebar" id="sidebar">
        <div class="logo-details">
            <div class="logo-icon">
                <i class='bx bx-package'></i>
            </div>
            <span class="logo_name">Gestion_NG</span>
        </div>

        <ul class="nav-links">
            <!-- Dashboard -->
            <li>
                <a href="dashboard.php"
                   class="<?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>"
                   data-tooltip="Dashboard">
                    <i class='bx bx-grid-alt nav-icon'></i>
                    <span class="links_name">Dashboard</span>
                </a>
            </li>

            <!-- Ventes -->
            <li>
                <a href="vente.php"
                   class="<?php echo $currentPage == 'vente.php' ? 'active' : ''; ?>"
                   data-tooltip="Ventes">
                    <i class='bx bx-shopping-bag nav-icon'></i>
                    <span class="links_name">Ventes</span>
                </a>
            </li>

            <!-- Articles -->
            <li>
                <a href="article.php"
                   class="<?php echo $currentPage == 'article.php' ? 'active' : ''; ?>"
                   data-tooltip="Articles">
                    <i class='bx bx-box nav-icon'></i>
                    <span class="links_name">Articles</span>
                </a>
            </li>

            <!-- Clients -->
            <li>
                <a href="client.php"
                   class="<?php echo $currentPage == 'client.php' ? 'active' : ''; ?>"
                   data-tooltip="Clients">
                    <i class='bx bx-user-circle nav-icon'></i>
                    <span class="links_name">Clients</span>
                </a>
            </li>

            <!-- Fournisseurs -->
            <li>
                <a href="fournisseur.php"
                   class="<?php echo $currentPage == 'fournisseur.php' ? 'active' : ''; ?>"
                   data-tooltip="Fournisseurs">
                    <i class='bx bx-buildings nav-icon'></i>
                    <span class="links_name">Fournisseurs</span>
                </a>
            </li>

            <!-- Commandes -->
            <li>
                <a href="commande.php"
                   class="<?php echo $currentPage == 'commande.php' ? 'active' : ''; ?>"
                   data-tooltip="Commandes">
                    <i class='bx bx-clipboard nav-icon'></i>
                    <span class="links_name">Commandes</span>
                </a>
            </li>

            <!-- Catégories -->
            <li>
                <a href="categorie.php"
                   class="<?php echo $currentPage == 'categorie.php' ? 'active' : ''; ?>"
                   data-tooltip="Catégories">
                    <i class='bx bx-category nav-icon'></i>
                    <span class="links_name">Catégories</span>
                </a>
            </li>

            <!-- Devis -->
            <li>
                <a href="devis.php"
                   class="<?php echo $currentPage == 'devis.php' ? 'active' : ''; ?>"
                   data-tooltip="Devis">
                    <i class='bx bx-file nav-icon'></i>
                    <span class="links_name">Devis</span>
                </a>
            </li>

            <li><div class="nav-separator"></div></li>

            <!-- Stock -->
            <li>
                <a href="stock.php"
                   class="<?php echo $currentPage == 'stock.php' ? 'active' : ''; ?>"
                   data-tooltip="Stock">
                    <i class='bx bx-coin-stack nav-icon'></i>
                    <span class="links_name">Stock</span>
                    <?php if ($stockAlertsCount > 0): ?>
                        <span class="nav-badge"><?php echo $stockAlertsCount; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Rapports -->
            <li>
                <a href="rapports.php"
                   class="<?php echo $currentPage == 'rapports.php' ? 'active' : ''; ?>"
                   data-tooltip="Rapports">
                    <i class='bx bx-bar-chart-alt-2 nav-icon'></i>
                    <span class="links_name">Rapports</span>
                </a>
            </li>

            <!-- Utilisateurs -->
            <li>
                <a href="utilisateurs.php"
                   class="<?php echo $currentPage == 'utilisateurs.php' ? 'active' : ''; ?>"
                   data-tooltip="Utilisateurs">
                    <i class='bx bx-group nav-icon'></i>
                    <span class="links_name">Utilisateurs</span>
                </a>
            </li>

            <li><div class="nav-separator"></div></li>

            <!-- Déconnexion -->
            <li class="log_out">
                <a href="../logout.php" data-tooltip="Déconnexion" onclick="confirmLogout(event)">
                    <i class='bx bx-log-out nav-icon'></i>
                    <span class="links_name">Déconnexion</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- ===================== HOME SECTION ===================== -->
    <section class="home-section">

        <!-- NAVBAR -->
        <nav class="hidden-print">
            <div class="nav-left">
                <div class="sidebar-button">
                    <i class='bx bx-menu sidebarBtn' id="sidebarBtn"></i>
                    <span class="dashboard-title"><?php echo $pageTitle; ?></span>
                </div>
                <div class="search-box">
                    <input type="text" placeholder="Rechercher..." id="globalSearch" autocomplete="off" />
                    <i class='bx bx-search search-icon'></i>
                </div>
            </div>

            <div class="nav-right">
                <!-- Notifications -->
                <div class="nav-notification" title="Alertes stock" onclick="window.location='stock.php'">
                    <i class='bx bx-bell'></i>
                    <?php if ($stockAlertsCount > 0): ?>
                        <span class="notif-badge"></span>
                    <?php endif; ?>
                </div>

                <!-- Theme Toggle -->
                <button class="theme-toggle" id="themeToggle" title="Basculer le thème">
                    <i class='bx bx-moon' id="themeIcon"></i>
                </button>

                <!-- Profile -->
                <div class="profile-details" onclick="toggleProfileMenu()">
                    <div class="profile-avatar">
                        <i class='bx bx-user'></i>
                    </div>
                    <span class="admin_name"><?php echo $_SESSION['user_name'] ?? 'Admin'; ?></span>
                    <i class='bx bx-chevron-down'></i>
                </div>
            </div>
        </nav>

        <!-- Profile Dropdown (hidden by default) -->
        <div id="profileDropdown" style="
            display: none;
            position: fixed;
            top: 80px;
            right: 28px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 16px 48px rgba(0,0,0,0.15);
            border: 1px solid #e2e8f0;
            z-index: 1000;
            min-width: 200px;
            overflow: hidden;
            animation: slideInUp 0.2s ease;
        ">
            <div style="padding: 16px; border-bottom: 1px solid #f1f5f9;">
                <div style="font-weight: 700; color: #0f172a; font-size: 14px;"><?php echo $_SESSION['user_name'] ?? 'Admin'; ?></div>
                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">Connecté en tant que <?php echo $_SESSION['user_role'] ?? 'Utilisateur'; ?></div>
            </div>
            <div style="padding: 8px;">
                <a href="#" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: #334155; font-size: 14px; font-weight: 500; transition: all 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                    <i class='bx bx-user' style="font-size: 18px; color: #6366f1;"></i> Mon profil
                </a>
                <a href="#" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: #334155; font-size: 14px; font-weight: 500; transition: all 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                    <i class='bx bx-cog' style="font-size: 18px; color: #6366f1;"></i> Paramètres
                </a>
                <a href="../logout.php" onclick="confirmLogout(event)" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: #ef4444; font-size: 14px; font-weight: 500; transition: all 0.2s;" onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='transparent'">
                    <i class='bx bx-log-out' style="font-size: 18px;"></i> Déconnexion
                </a>
            </div>
        </div>
