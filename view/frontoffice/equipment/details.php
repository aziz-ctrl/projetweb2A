<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails - EQUIP RENT</title>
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
        .detail-layout {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }
        @media (max-width: 768px) {
            .detail-layout {
                grid-template-columns: 1fr;
            }
        }
        .eq-image-large {
            background-color: var(--surface);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8rem;
        }
        .eq-info {
            display: flex;
            flex-direction: column;
        }
        .eq-category {
            color: var(--primary);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }
        .eq-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        .eq-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 1.5rem;
        }
        .eq-description {
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
            background: var(--surface);
            padding: 1.5rem;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
        }
        .info-item-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 0.25rem;
        }
        .info-item-value {
            font-weight: 600;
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

<div class="detail-layout">
    <div class="eq-image-large">
        <?php
            $icon = '📦';
            if(stripos($equipment['nom_categorie'], 'informatique') !== false) $icon = '💻';
            if(stripos($equipment['nom_categorie'], 'audiovisuel') !== false) $icon = '📷';
            if(stripos($equipment['nom_categorie'], 'mobilier') !== false) $icon = '🪑';
            echo $icon;
        ?>
    </div>
    
    <div class="eq-info">
        <a href="index.php?action=catalog" style="color: var(--text-muted); text-decoration: none; margin-bottom: 1rem; display: inline-block;">← Retour au catalogue</a>
        
        <div class="eq-category"><?= htmlspecialchars($equipment['nom_categorie']) ?></div>
        <h1 class="eq-title"><?= htmlspecialchars($equipment['nom']) ?></h1>
        <div class="eq-price"><?= htmlspecialchars($equipment['prix_journalier']) ?> DT <span style="font-size: 1rem; color: var(--text-muted); font-weight: normal;">/ jour</span></div>
        
        <p class="eq-description"><?= nl2br(htmlspecialchars($equipment['description'])) ?></p>
        
        <div class="info-grid">
            <div>
                <div class="info-item-label">État de l'équipement</div>
                <div class="info-item-value" style="text-transform: capitalize;"><?= htmlspecialchars($equipment['etat']) ?></div>
            </div>
            <div>
                <div class="info-item-label">Disponibilité</div>
                <div class="info-item-value">
                    <?php if($equipment['etat'] === 'disponible' && $equipment['stock_actuel'] > 0): ?>
                        <span style="color: var(--success);">En stock</span>
                    <?php else: ?>
                        <span style="color: var(--danger);">Indisponible</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <?php if($equipment['etat'] === 'disponible' && $equipment['stock_actuel'] > 0): ?>
            <a href="index.php?action=request_rental&id_equipement=<?= $equipment['id_equipement'] ?>" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem; text-align: center;">Demander une location</a>
        <?php else: ?>
            <button class="btn" style="background: var(--text-muted); color: white; cursor: not-allowed; font-size: 1.1rem; padding: 1rem; text-align: center;" disabled>Non disponible pour le moment</button>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
