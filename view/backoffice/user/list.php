<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateurs - EQUIP RENT</title>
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
                    <a href="index.php?action=list_users" class="sidebar-link active">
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
                <div class="topbar-title">Gestion des Utilisateurs</div>
                <div class="topbar-actions">
                    <div class="user-menu">
                        <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
                        <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="content-wrapper">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Liste des utilisateurs</div>
                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                            <a href="index.php?action=add_user" class="btn btn-primary">➕ Ajouter un utilisateur</a>
                        <?php endif; ?>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-container" style="border:none; box-shadow:none; border-radius:0;">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom Complet</th>
                                        <th>Email</th>
                                        <th>Rôle</th>
                                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                                        <th>Actions</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td style="color: var(--text-muted); font-weight: 500;">#<?= $u['id_utilisateur'] ?></td>
                                        <td style="font-weight: 500;"><?= htmlspecialchars($u['nom'] . ' ' . $u['prenom']) ?></td>
                                        <td><?= htmlspecialchars($u['email']) ?></td>
                                        <td>
                                            <?php 
                                            $r = $u['role'];
                                            if($r == 'responsable') echo '<span class="badge badge-maintenance">Responsable</span>';
                                            elseif($r == 'agent') echo '<span class="badge badge-rented">Agent</span>';
                                            else echo '<span class="badge badge-gray">Client</span>';
                                            ?>
                                        </td>
                                        
                                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                                        <td>
                                            <a href="index.php?action=edit_user&id=<?= $u['id_utilisateur'] ?>" class="btn btn-warning" style="padding: 4px 10px; font-size: 0.8rem; margin-right: 4px;">Modifier</a>
                                            <a href="index.php?action=delete_user&id=<?= $u['id_utilisateur'] ?>" class="btn btn-danger" style="padding: 4px 10px; font-size: 0.8rem;" onclick="return confirm('Confirmez-vous la suppression ?');">Supprimer</a>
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
