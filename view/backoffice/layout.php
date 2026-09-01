<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - EQUIP RENT' : 'BackOffice - EQUIP RENT' ?></title>
    <link rel="stylesheet" href="view/css/style.css?v=<?= filemtime('view/css/style.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bo-body">
    <div class="bo-app-container">
        <!-- Sidebar -->
        <aside class="bo-sidebar">
            <div class="bo-sidebar-logo">
                <span class="icon">📦</span> EQUIP RENT
            </div>
            <nav class="bo-sidebar-menu">
                 <div class="bo-sidebar-item">
                     <a href="index.php?action=dashboard" class="bo-sidebar-link <?= (isset($_GET['action']) && $_GET['action'] == 'dashboard' || !isset($_GET['action'])) ? 'active' : '' ?>">
                         <span class="bo-sidebar-icon">📊</span> Dashboard
                     </a>
                 </div>

                 <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'responsable'): ?>
                     <div class="bo-sidebar-section">Inventaire</div>
                     <div class="bo-sidebar-item">
                         <a href="index.php?action=list_equipments" class="bo-sidebar-link <?= (isset($_GET['action']) && in_array($_GET['action'], ['list_equipments', 'add_equipment', 'edit_equipment'])) ? 'active' : '' ?>">
                             <span class="bo-sidebar-icon">🔧</span> Équipements
                         </a>
                     </div>
                     <div class="bo-sidebar-item">
                         <a href="index.php?action=list_categories" class="bo-sidebar-link <?= (isset($_GET['action']) && in_array($_GET['action'], ['list_categories', 'add_category', 'edit_category'])) ? 'active' : '' ?>">
                             <span class="bo-sidebar-icon">📁</span> Catégories
                         </a>
                     </div>
                 <?php endif; ?>

                 <?php if (isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['agent', 'responsable'])): ?>
                     <div class="bo-sidebar-section">Locations</div>
                     <div class="bo-sidebar-item">
                         <a href="index.php?action=list_rentals" class="bo-sidebar-link <?= (isset($_GET['action']) && in_array($_GET['action'], ['list_rentals', 'detail_rental', 'return_rental'])) ? 'active' : '' ?>">
                             <span class="bo-sidebar-icon">📝</span> Demandes & Locations
                         </a>
                     </div>
                 <?php endif; ?>

                 <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'responsable'): ?>
                     <div class="bo-sidebar-section">Administration</div>
                     <div class="bo-sidebar-item">
                         <a href="index.php?action=list_users" class="bo-sidebar-link <?= (isset($_GET['action']) && in_array($_GET['action'], ['list_users', 'add_user', 'edit_user'])) ? 'active' : '' ?>">
                             <span class="bo-sidebar-icon">👥</span> Utilisateurs
                         </a>
                     </div>
                 <?php endif; ?>
             </nav>
        </aside>

        <!-- Main Content -->
        <main class="bo-main-content">
            <!-- Topbar -->
            <header class="bo-topbar">
                <div class="bo-topbar-title"><?= isset($pageTitle) ? $pageTitle : 'Dashboard' ?></div>
                <div class="bo-topbar-actions">
                    <div class="bo-user-menu">
                        <div class="bo-user-info">
                            <span class="bo-user-name"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                            <span class="bo-user-role badge-role-<?= $_SESSION['user_role'] ?>"><?= ucfirst($_SESSION['user_role']) ?></span>
                        </div>
                        <div class="bo-user-avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
                    </div>
                    <a href="index.php?action=logout" class="bo-btn-logout">
                        <span class="bo-sidebar-icon">🚪</span> Logout
                    </a>
                </div>
            </header>

            <!-- Content Area -->
            <div class="bo-content-wrapper">
                <?= $content ?>
            </div>
        </main>
    </div>
</body>
</html>
