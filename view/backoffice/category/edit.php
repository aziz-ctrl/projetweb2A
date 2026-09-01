<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Catégorie - EQUIP RENT</title>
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
                    <a href="index.php" class="sidebar-link">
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
                    <a href="index.php?action=list_categories" class="sidebar-link active"><span class="sidebar-icon">📁</span> Catégories</a>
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
            <header class="topbar">
                <div class="topbar-title">Modifier la Catégorie</div>
                <div class="topbar-actions">
                    <div class="user-menu">
                        <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
                        <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    </div>
                </div>
            </header>

            <div class="content-wrapper">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">⚠ <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <div class="card" style="max-width: 600px;">
                    <div class="card-header">
                        <div class="card-title">Mise à jour (ID: <?= htmlspecialchars($category['id_categorie']) ?>)</div>
                    </div>
                    <div class="card-body">
                        <form id="form-category-edit" method="POST" action="index.php?action=edit_category&id=<?= $category['id_categorie'] ?>" class="form">
                            <div class="form-group">
                                <label class="form-label">Nom de la catégorie</label>
                                <input type="text" name="nom_categorie" class="form-control" value="<?= htmlspecialchars($category['nom_categorie']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($category['description']) ?></textarea>
                            </div>
                            
                            <div class="form-actions mt-3">
                                <button type="submit" class="btn btn-warning">Mettre à jour la catégorie</button>
                                <a href="index.php?action=list_categories" class="btn btn-outline">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
<script src="view/js/controle.js"></script>
</body>
</html>
