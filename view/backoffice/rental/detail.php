<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail Location - EQUIP RENT</title>
    <link rel="stylesheet" href="view/css/style.css">
</head>
<body>
<div class="app-container">
    <aside class="sidebar">
        <div class="sidebar-logo"><span>📦</span> EQUIP RENT</div>
        <nav class="sidebar-menu">
            <div class="sidebar-section">Main Menu</div>
            <div class="sidebar-item"><a href="index.php" class="sidebar-link"><span class="sidebar-icon">📊</span> Dashboard</a></div>
            <?php if ($_SESSION['user_role'] == 'responsable' || $_SESSION['user_role'] == 'agent'): ?>
            <div class="sidebar-item"><a href="index.php?action=list_users" class="sidebar-link"><span class="sidebar-icon">👥</span> Utilisateurs</a></div>
            <?php endif; ?>
            <div class="sidebar-section">Inventaire</div>
            <div class="sidebar-item"><a href="index.php?action=list_equipments" class="sidebar-link"><span class="sidebar-icon">🔧</span> Équipements</a></div>
            <div class="sidebar-item"><a href="index.php?action=list_categories" class="sidebar-link"><span class="sidebar-icon">📁</span> Catégories</a></div>
            <div class="sidebar-item"><a href="index.php?action=list_rentals" class="sidebar-link active"><span class="sidebar-icon">📝</span> Locations</a></div>
        </nav>
        <div class="sidebar-user">
            <a href="index.php?action=logout" class="sidebar-link" style="color: #fca5a5;"><span class="sidebar-icon">🚪</span> Déconnexion</a>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-title">Détail Location #<?= $rental['id_location'] ?></div>
            <div class="topbar-actions">
                <div class="user-menu">
                    <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
                    <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                </div>
            </div>
        </header>

        <div class="content-wrapper">
            <?php
            $debut = new DateTime($rental['date_debut']);
            $fin = new DateTime($rental['date_fin']);
            $duree = $debut->diff($fin)->days + 1;
            ?>
            <div class="card" style="max-width: 800px;">
                <div class="card-header">
                    <div class="card-title">Fiche de Location</div>
                    <?php
                    $s = $rental['statut'];
                    if ($s === 'en attente') echo '<span class="badge badge-maintenance" style="font-size:1rem; padding:6px 14px;">En attente</span>';
                    elseif ($s === 'en cours') echo '<span class="badge badge-rented" style="font-size:1rem; padding:6px 14px;">En cours</span>';
                    elseif ($s === 'terminée') echo '<span class="badge badge-available" style="font-size:1rem; padding:6px 14px;">Terminée</span>';
                    elseif ($s === 'annulée') echo '<span class="badge badge-damaged" style="font-size:1rem; padding:6px 14px;">Annulée</span>';
                    ?>
                </div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Client</div>
                            <div style="font-size: 1.1rem; font-weight: 500;"><?= htmlspecialchars($rental['client_prenom'] . ' ' . $rental['client_nom']) ?></div>
                            <div style="color: var(--text-muted);"><?= htmlspecialchars($rental['client_email']) ?></div>
                        </div>
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Équipement</div>
                            <div style="font-size: 1.1rem; font-weight: 500;"><?= htmlspecialchars($rental['equipement_nom']) ?></div>
                            <div style="color: var(--text-muted);"><?= $rental['prix_journalier'] ?> DT / jour</div>
                        </div>
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Période</div>
                            <div><?= $rental['date_debut'] ?> → <?= $rental['date_fin'] ?></div>
                            <div style="color: var(--text-muted);"><?= $duree ?> jour(s)</div>
                        </div>
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Tarification</div>
                            <div>Base : <?= number_format($rental['montant_total'] - $rental['frais_additionnels'], 2) ?> DT</div>
                            <?php if ($rental['frais_additionnels'] > 0): ?>
                                <div style="color: var(--warning);">Frais additionnels : <?= number_format($rental['frais_additionnels'], 2) ?> DT</div>
                            <?php endif; ?>
                            <div style="font-size: 1.25rem; font-weight: 700; color: var(--success);">Total : <?= number_format($rental['montant_total'], 2) ?> DT</div>
                        </div>
                        <?php if ($rental['date_retour_effective']): ?>
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Retour effectif</div>
                            <div><?= $rental['date_retour_effective'] ?></div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-actions" style="border-top: 1px solid var(--border); padding-top: 20px; margin-top: 8px;">
                        <?php if ($rental['statut'] === 'en attente'): ?>
                            <a href="index.php?action=validate_rental&id=<?= $rental['id_location'] ?>" class="btn btn-success" onclick="return confirm('Confirmer la validation ?');">✅ Valider</a>
                            <a href="index.php?action=cancel_rental&id=<?= $rental['id_location'] ?>" class="btn btn-danger" onclick="return confirm('Annuler cette location ?');">❌ Annuler</a>
                        <?php elseif ($rental['statut'] === 'en cours'): ?>
                            <a href="index.php?action=return_rental&id=<?= $rental['id_location'] ?>" class="btn btn-warning">📦 Enregistrer le retour</a>
                        <?php endif; ?>
                        <a href="index.php?action=list_rentals" class="btn btn-outline">← Retour à la liste</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
