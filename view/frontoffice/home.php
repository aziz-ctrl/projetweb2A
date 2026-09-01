<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - EQUIP RENT</title>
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
        .hero-section {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 4rem 2rem;
            text-align: center;
            border-radius: var(--radius-lg);
            margin-bottom: 2rem;
        }
        .hero-section h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .hero-section p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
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
        <a href="index.php?action=home" style="color: var(--primary-light);">Accueil</a>
        <a href="index.php?action=catalog">Équipements</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="index.php?action=my_rentals">Mes locations</a>
            <a href="index.php?action=logout" style="color: var(--danger-light);">Déconnexion</a>
        <?php else: ?>
            <a href="index.php?action=login">Sign In</a>
            <a href="index.php?action=register" style="color: var(--primary-light);">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>

<div class="content-wrapper" style="max-width: 1200px; margin: 0 auto; padding: 2rem;">
    <section class="hero-section">
        <h1>Equipment Rental Management</h1>
        <p>Trouvez et louez facilement le matériel professionnel dont vous avez besoin pour vos projets.</p>
        <a href="index.php?action=catalog" class="btn btn-primary" style="background-color: white; color: var(--primary-dark); font-weight: bold; padding: 0.75rem 2rem; border-radius: 50px;">
            Parcourir le catalogue
        </a>
    </section>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="color: var(--primary-dark);">Nouveautés</h2>
        <a href="index.php?action=catalog" style="color: var(--primary); font-weight: 500; text-decoration: none;">Voir tout →</a>
    </div>

    <div class="catalog-grid">
        <?php foreach ($recent_equipments as $e): ?>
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
    </div>
</div>

</body>
</html>
