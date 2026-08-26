<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Équipement - EQUIP RENT</title>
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
                <div class="topbar-title">Détails de l'équipement</div>
                <div class="topbar-actions">
                    <div class="user-menu">
                        <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
                        <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    </div>
                </div>
            </header>

            <div class="content-wrapper">
                <div class="card" style="max-width: 800px;">
                    <div class="card-header">
                        <div class="card-title">Fiche de renseignement</div>
                        <div>
                            <?php 
                            $etat = $equipment['etat'];
                            if($etat == 'disponible') echo '<span class="badge badge-available" style="font-size:1rem; padding:6px 12px;">Disponible</span>';
                            elseif($etat == 'en location') echo '<span class="badge badge-rented" style="font-size:1rem; padding:6px 12px;">En location</span>';
                            elseif($etat == 'maintenance') echo '<span class="badge badge-maintenance" style="font-size:1rem; padding:6px 12px;">Maintenance</span>';
                            else echo '<span class="badge badge-damaged" style="font-size:1rem; padding:6px 12px;">Endommagé</span>';
                            ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <h2 style="margin-bottom: 24px; color: var(--primary-dark);"><?= htmlspecialchars($equipment['nom']) ?></h2>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;">
                            <div>
                                <div style="color: var(--text-muted); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Catégorie</div>
                                <div style="font-size: 1.1rem; font-weight: 500;"><?= htmlspecialchars($equipment['nom_categorie']) ?></div>
                            </div>
                            <div>
                                <div style="color: var(--text-muted); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Prix journalier</div>
                                <div style="font-size: 1.1rem; font-weight: 500; color: var(--success);"><?= htmlspecialchars($equipment['prix_journalier']) ?> DT</div>
                            </div>
                            <div>
                                <div style="color: var(--text-muted); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Stock actuel</div>
                                <div style="font-size: 1.1rem; font-weight: 500;">
                                    <?= htmlspecialchars($equipment['stock_actuel']) ?>
                                    <?php if($equipment['stock_actuel'] <= $equipment['seuil_alerte']): ?>
                                        <span style="color:var(--danger); font-size:1rem; font-weight:bold; margin-left: 8px;">(Seuil d'alerte atteint !)</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div>
                                <div style="color: var(--text-muted); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Seuil d'alerte</div>
                                <div style="font-size: 1.1rem; font-weight: 500;"><?= htmlspecialchars($equipment['seuil_alerte']) ?></div>
                            </div>
                        </div>

                        <div>
                            <div style="color: var(--text-muted); font-size: 0.85rem; font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">Description</div>
                            <div style="background: var(--background); padding: 16px; border-radius: var(--radius-md); border: 1px solid var(--border);">
                                <?= nl2br(htmlspecialchars($equipment['description'])) ?>
                            </div>
                        </div>

                        <div class="form-actions mt-3" style="border-top: 1px solid var(--border); padding-top: 24px; margin-top: 32px;">
                            <?php if($_SESSION['user_role'] == 'responsable'): ?>
                                <a href="index.php?action=edit_equipment&id=<?= $equipment['id_equipement'] ?>" class="btn btn-warning">Modifier l'équipement</a>
                            <?php endif; ?>
                            <a href="index.php?action=list_equipments" class="btn btn-outline">Retour à la liste</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
