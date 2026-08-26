<?php
session_start();
require_once 'controller/UserController.php';
require_once 'controller/CategoryController.php';
require_once 'controller/EquipmentController.php';

// Routeur simple
$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

$userController = new UserController();
$categoryController = new CategoryController();
$equipmentController = new EquipmentController();

switch ($action) {
    // ---- ROUTES USER ----
    case 'login':
        $userController->login();
        break;
    case 'logout':
        $userController->logout();
        break;
    case 'list_users':
        $userController->list();
        break;
    case 'add_user':
        $userController->add();
        break;
    case 'edit_user':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $userController->edit($id);
        else header('Location: index.php?action=list_users');
        break;
    case 'delete_user':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $userController->delete($id);
        else header('Location: index.php?action=list_users');
        break;

    // ---- ROUTES CATEGORY ----
    case 'list_categories':
        $categoryController->list();
        break;
    case 'add_category':
        $categoryController->add();
        break;
    case 'edit_category':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $categoryController->edit($id);
        else header('Location: index.php?action=list_categories');
        break;
    case 'delete_category':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $categoryController->delete($id);
        else header('Location: index.php?action=list_categories');
        break;

    // ---- ROUTES EQUIPMENT ----
    case 'list_equipments':
        $equipmentController->list();
        break;
    case 'detail_equipment':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $equipmentController->detail($id);
        else header('Location: index.php?action=list_equipments');
        break;
    case 'add_equipment':
        $equipmentController->add();
        break;
    case 'edit_equipment':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $equipmentController->edit($id);
        else header('Location: index.php?action=list_equipments');
        break;
    case 'delete_equipment':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $equipmentController->delete($id);
        else header('Location: index.php?action=list_equipments');
        break;

    case 'dashboard':
    default:
        if (!isset($_SESSION['user_role'])) {
            header('Location: index.php?action=login');
        } else {
            ?>
            <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Dashboard - EQUIP RENT</title>
                <link rel="stylesheet" href="view/css/style.css">
            </head>
            <body>
                <div class="app-container">
                    <!-- Sidebar -->
                    <aside class="sidebar">
                        <div class="sidebar-logo">
                            <span>📦</span> EQUIP RENT
                        </div>
                        <nav class="sidebar-menu">
                            <div class="sidebar-section">Main Menu</div>
                            <div class="sidebar-item">
                                <a href="index.php" class="sidebar-link active">
                                    <span class="sidebar-icon">📊</span> Dashboard
                                </a>
                            </div>
                            <?php if ($_SESSION['user_role'] == 'responsable' || $_SESSION['user_role'] == 'agent'): ?>
                            <div class="sidebar-item">
                                <a href="index.php?action=list_users" class="sidebar-link">
                                    <span class="sidebar-icon">👥</span> Utilisateurs
                                </a>
                            </div>
                            <?php endif; ?>
                            <div class="sidebar-section">Inventaire</div>
                            <div class="sidebar-item">
                                <a href="index.php?action=list_equipments" class="sidebar-link"><span class="sidebar-icon">🔧</span> Équipements</a>
                            </div>
                            <div class="sidebar-item">
                                <a href="index.php?action=list_categories" class="sidebar-link"><span class="sidebar-icon">📁</span> Catégories</a>
                            </div>
                            <div class="sidebar-item">
                                <a href="#" class="sidebar-link"><span class="sidebar-icon">📝</span> Locations</a>
                            </div>
                        </nav>
                        <div class="sidebar-user">
                            <a href="index.php?action=logout" class="sidebar-link" style="color: #fca5a5;">
                                <span class="sidebar-icon">🚪</span> Déconnexion
                            </a>
                        </div>
                    </aside>

                    <!-- Main Content -->
                    <main class="main-content">
                        <!-- Topbar -->
                        <header class="topbar">
                            <div class="topbar-title">Dashboard</div>
                            <div class="topbar-actions">
                                <div class="user-menu">
                                    <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
                                    <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                                </div>
                            </div>
                        </header>

                        <!-- Content -->
                        <div class="content-wrapper">
                            <div class="kpi-grid">
                                <div class="kpi-card">
                                    <div class="kpi-icon">🔧</div>
                                    <div class="kpi-content">
                                        <div class="kpi-label">Équipements</div>
                                        <div class="kpi-value">124</div>
                                        <div class="kpi-trend trend-up">↑ +8 ce mois</div>
                                    </div>
                                </div>
                                <div class="kpi-card">
                                    <div class="kpi-icon" style="color: var(--success); background: var(--success-bg);">✅</div>
                                    <div class="kpi-content">
                                        <div class="kpi-label">Disponibles</div>
                                        <div class="kpi-value">82</div>
                                        <div class="kpi-trend trend-neutral">66% du stock</div>
                                    </div>
                                </div>
                                <div class="kpi-card">
                                    <div class="kpi-icon" style="color: var(--info); background: var(--info-bg);">🔄</div>
                                    <div class="kpi-content">
                                        <div class="kpi-label">En location</div>
                                        <div class="kpi-value">31</div>
                                        <div class="kpi-trend trend-neutral">25% du stock</div>
                                    </div>
                                </div>
                                <div class="kpi-card">
                                    <div class="kpi-icon" style="color: var(--warning); background: var(--warning-bg);">⚠️</div>
                                    <div class="kpi-content">
                                        <div class="kpi-label">Maintenance</div>
                                        <div class="kpi-value">11</div>
                                        <div class="kpi-trend trend-down">Attention requise</div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">Vue d'ensemble</div>
                                </div>
                                <div class="card-body">
                                    <h3>Bienvenue, <?= htmlspecialchars($_SESSION['user_name']) ?></h3>
                                    <p class="mt-3">
                                        Rôle actif : <span class="badge badge-gray"><?= htmlspecialchars($_SESSION['user_role']) ?></span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </body>
            </html>
            <?php
        }
        break;
}
