<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories - EQUIP RENT</title>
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
                <div class="topbar-title">Gestion des Catégories</div>
                <div class="topbar-actions">
                    <div class="user-menu">
                        <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
                        <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    </div>
                </div>
            </header>

            <div class="content-wrapper">
                <?php if ($error === 'impossible_delete'): ?>
                    <div class="alert alert-danger">
                        ⚠ <strong>Suppression impossible :</strong> Cette catégorie contient des équipements ! Veuillez d'abord supprimer ou réassigner les équipements liés.
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Toutes les catégories</div>
                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                            <a href="index.php?action=add_category" class="btn btn-primary">➕ Nouvelle catégorie</a>
                        <?php endif; ?>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-container" style="border:none; box-shadow:none; border-radius:0;">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom de la catégorie</th>
                                        <th>Description</th>
                                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                                        <th>Actions</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $c): ?>
                                    <tr>
                                        <td style="color: var(--text-muted); font-weight: 500;">#<?= $c['id_categorie'] ?></td>
                                        <td style="font-weight: 600;"><?= htmlspecialchars($c['nom_categorie']) ?></td>
                                        <td style="color: var(--text-muted);"><?= htmlspecialchars(substr($c['description'], 0, 50)) ?><?= strlen($c['description']) > 50 ? '...' : '' ?></td>
                                        
                                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                                        <td>
                                            <a href="index.php?action=edit_category&id=<?= $c['id_categorie'] ?>" class="btn btn-warning" style="padding: 4px 10px; font-size: 0.8rem; margin-right: 4px;">Modifier</a>
                                            <a href="index.php?action=delete_category&id=<?= $c['id_categorie'] ?>" class="btn btn-danger" style="padding: 4px 10px; font-size: 0.8rem;" onclick="return confirm('Confirmez-vous la suppression de cette catégorie ?');">Supprimer</a>
                                        </td>
                                        <?php endif; ?>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
