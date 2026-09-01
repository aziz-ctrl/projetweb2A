<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue - EQUIP RENT</title>
    <link rel="stylesheet" href="view/css/style.css">
    <style>
        .front-nav {
            background-color: var(--primary-dark);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .front-nav a {
            color: var(--text-inverse);
            text-decoration: none;
            margin-right: 1.5rem;
            font-weight: 500;
        }
        .front-nav a:hover {
            color: var(--primary-light);
        }
        .catalog-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 2rem;
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        @media (max-width: 768px) {
            .catalog-layout {
                grid-template-columns: 1fr;
            }
        }
        .filter-sidebar {
            background: var(--surface);
            border-radius: var(--radius-md);
            padding: 1.5rem;
            border: 1px solid var(--border);
            align-self: flex-start;
        }
        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        .eq-card {
            background: var(--surface);
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            flex-direction: column;
        }
        .eq-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }
        .eq-image {
            height: 150px;
            background-color: var(--background);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            border-bottom: 1px solid var(--border);
        }
        .eq-body {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .eq-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text);
        }
        .eq-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1rem;
        }
        .eq-category {
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
        .eq-actions {
            margin-top: auto;
        }
    </style>
</head>
<body style="background-color: var(--background);">

<nav class="front-nav">
    <div style="font-weight: bold; font-size: 1.25rem; color: white;">📦 EQUIP RENT</div>
    <div>
        <a href="index.php?action=home">Accueil</a>
        <a href="index.php?action=catalog" style="color: var(--primary-light);">Équipements</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="index.php?action=my_rentals">Mes locations</a>
            <a href="index.php?action=logout" style="color: var(--danger-light);">Déconnexion</a>
        <?php else: ?>
            <a href="index.php?action=login">Sign In</a>
            <a href="index.php?action=register" style="color: var(--primary-light);">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>

<div class="catalog-layout">
    <aside class="filter-sidebar">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.2rem;">🔍 Filtres</h3>
        <form method="GET" action="index.php">
            <input type="hidden" name="action" value="catalog">
            
            <div class="form-group">
                <label class="form-label">Nom de l'équipement</label>
                <input type="text" name="search_nom" class="form-control" value="<?= isset($_GET['search_nom']) ? htmlspecialchars($_GET['search_nom']) : '' ?>" placeholder="Rechercher...">
            </div>
            
            <div class="form-group">
                <label class="form-label">Catégorie</label>
                <select name="search_categorie" class="form-select">
                    <option value="">Toutes les catégories</option>
                    <?php foreach($categories as $c): ?>
                        <option value="<?= $c['id_categorie'] ?>" <?= (isset($_GET['search_categorie']) && $_GET['search_categorie'] == $c['id_categorie']) ? 'selected' : '' ?>><?= htmlspecialchars($c['nom_categorie']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Disponibilité</label>
                <select name="search_dispo" class="form-select">
                    <option value="">Peu importe</option>
                    <option value="oui" <?= (isset($_GET['search_dispo']) && $_GET['search_dispo'] == 'oui') ? 'selected' : '' ?>>Disponible immédiatement</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Prix maximum (DT/j)</label>
                <input type="number" name="search_prix_max" class="form-control" min="0" step="0.01" value="<?= isset($_GET['search_prix_max']) ? htmlspecialchars($_GET['search_prix_max']) : '' ?>">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Appliquer les filtres</button>
        </form>
    </aside>

    <main>
        <div style="margin-bottom: 1.5rem; color: var(--text-muted);">
            <?= count($equipments) ?> équipement(s) trouvé(s)
        </div>

        <div class="catalog-grid">
            <?php if(count($equipments) > 0): ?>
                <?php foreach ($equipments as $e): ?>
                    <div class="eq-card">
                        <div class="eq-image">
                            <?php
                                $icon = '📦';
                                if(stripos($e['nom_categorie'], 'informatique') !== false) $icon = '💻';
                                if(stripos($e['nom_categorie'], 'audiovisuel') !== false) $icon = '📷';
                                if(stripos($e['nom_categorie'], 'mobilier') !== false) $icon = '🪑';
                                echo $icon;
                            ?>
                        </div>
                        <div class="eq-body">
                            <div class="eq-category"><?= htmlspecialchars($e['nom_categorie']) ?></div>
                            <div class="eq-title"><?= htmlspecialchars($e['nom']) ?></div>
                            <div class="eq-price"><?= htmlspecialchars($e['prix_journalier']) ?> DT <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: normal;">/ jour</span></div>
                            
                            <?php if($e['etat'] === 'disponible' && $e['stock_actuel'] > 0): ?>
                                <span class="badge badge-available" style="margin-bottom: 1rem; align-self: flex-start;">Disponible</span>
                            <?php else: ?>
                                <span class="badge badge-maintenance" style="margin-bottom: 1rem; align-self: flex-start;">Indisponible</span>
                            <?php endif; ?>
                            
                            <div class="eq-actions">
                                <a href="index.php?action=catalog_detail&id=<?= $e['id_equipement'] ?>" class="btn btn-outline" style="width: 100%; text-align: center;">Voir les détails</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; background: var(--surface); border-radius: var(--radius-md); border: 1px solid var(--border);">
                    <h3 style="color: var(--text-muted);">Aucun équipement trouvé</h3>
                    <p>Essayez de modifier vos critères de recherche.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

</body>
</html>
