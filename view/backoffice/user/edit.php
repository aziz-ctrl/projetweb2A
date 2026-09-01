<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Utilisateur - EQUIP RENT</title>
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
            <header class="topbar">
                <div class="topbar-title">Modifier utilisateur</div>
                <div class="topbar-actions">
                    <div class="user-menu">
                        <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
                        <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    </div>
                </div>
            </header>

            <div class="content-wrapper">
                <div class="card" style="max-width: 600px;">
                    <div class="card-header">
                        <div class="card-title">Mise à jour (ID: <?= htmlspecialchars($user['id_utilisateur']) ?>)</div>
                    </div>
                    <div class="card-body">
                        <form id="form-user-edit" method="POST" action="index.php?action=edit_user&id=<?= $user['id_utilisateur'] ?>" class="form">
                            <div class="form-group">
                                <label class="form-label">Nom</label>
                                <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($user['nom']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Prénom</label>
                                <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($user['prenom']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="text" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Nouveau Mot de passe</label>
                                <div style="margin-bottom:8px; color:var(--text-muted); font-size:0.8rem;">(Laissez vide pour conserver l'actuel)</div>
                                <input type="password" name="mot_de_passe" class="form-control">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Rôle</label>
                                <select name="role" class="form-select">
                                    <option value="client" <?= $user['role'] == 'client' ? 'selected' : '' ?>>Client</option>
                                    <option value="agent" <?= $user['role'] == 'agent' ? 'selected' : '' ?>>Agent de location</option>
                                    <option value="responsable" <?= $user['role'] == 'responsable' ? 'selected' : '' ?>>Responsable inventaire</option>
                                </select>
                            </div>
                            
                            <div class="form-actions mt-3">
                                <button type="submit" class="btn btn-warning">Mettre à jour</button>
                                <a href="index.php?action=list_users" class="btn btn-outline">Annuler</a>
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
