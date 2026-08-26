<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Équipement - EQUIP RENT</title>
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
                    <a href="index.php?action=list_equipments" class="sidebar-link active"><span class="sidebar-icon">🔧</span> Équipements</a>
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
                <div class="topbar-title">Ajouter un Équipement</div>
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
                        <div class="card-title">Détails de l'équipement</div>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="index.php?action=add_equipment" class="form">
                            
                            <div class="form-group">
                                <label class="form-label">Nom</label>
                                <input type="text" name="nom" class="form-control" required placeholder="Ex: Appareil Photo Canon">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Catégorie</label>
                                <select name="id_categorie" class="form-select" required>
                                    <option value="">-- Sélectionner une catégorie --</option>
                                    <?php foreach ($categories as $c): ?>
                                        <option value="<?= $c['id_categorie'] ?>"><?= htmlspecialchars($c['nom_categorie']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group" style="display:flex; gap:16px;">
                                <div style="flex:1;">
                                    <label class="form-label">Prix journalier (DT)</label>
                                    <input type="number" step="0.01" name="prix_journalier" class="form-control" required min="0">
                                </div>
                                <div style="flex:1;">
                                    <label class="form-label">État</label>
                                    <select name="etat" class="form-select" required>
                                        <option value="disponible">Disponible</option>
                                        <option value="en location">En location</option>
                                        <option value="maintenance">Maintenance</option>
                                        <option value="endommagé">Endommagé</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group" style="display:flex; gap:16px;">
                                <div style="flex:1;">
                                    <label class="form-label">Stock actuel</label>
                                    <input type="number" name="stock_actuel" class="form-control" required min="0">
                                </div>
                                <div style="flex:1;">
                                    <label class="form-label">Seuil d'alerte</label>
                                    <input type="number" name="seuil_alerte" class="form-control" required min="0">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Informations additionnelles..."></textarea>
                            </div>
                            
                            <div class="form-actions mt-3">
                                <button type="submit" class="btn btn-success">Enregistrer l'équipement</button>
                                <a href="index.php?action=list_equipments" class="btn btn-outline">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
