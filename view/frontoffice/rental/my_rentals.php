<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Locations - EQUIP RENT</title>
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
    </style>
</head>
<body style="background-color: var(--background);">

<nav class="front-nav">
    <div style="font-weight: bold; font-size: 1.25rem; color: white;">📦 EQUIP RENT</div>
    <div>
        <a href="index.php?action=home">Accueil</a>
        <a href="index.php?action=catalog">Équipements</a>
        <a href="index.php?action=my_rentals" style="color: var(--primary-light);">Mes locations</a>
        <a href="index.php?action=logout" style="color: var(--danger-light);">Déconnexion</a>
    </div>
</nav>

<div class="content-wrapper" style="max-width: 1000px; margin: 2rem auto; padding: 0 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; color: var(--text);">Mes Locations</h1>
        <a href="index.php?action=request_rental" class="btn btn-primary">+ Nouvelle demande</a>
    </div>

    <?php if (isset($_GET['success']) && $_GET['success'] === 'created'): ?>
        <div class="alert" style="background: var(--success-bg); color: var(--success-text); border: 1px solid var(--success); margin-bottom: 1.5rem;">
            ✅ Votre demande de location a été envoyée. Elle sera traitée prochainement par notre équipe.
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Historique de mes demandes</div>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-container" style="border:none; box-shadow:none; border-radius:0;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Équipement</th>
                            <th>Dates</th>
                            <th>Durée</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Documents</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($rentals) > 0): ?>
                            <?php foreach ($rentals as $r): ?>
                            <?php
                                $debut = new DateTime($r['date_debut']);
                                $fin = new DateTime($r['date_fin']);
                                $duree = $debut->diff($fin)->days + 1;
                            ?>
                            <tr>
                                <td style="color: var(--text-muted);">#<?= $r['id_location'] ?></td>
                                <td style="font-weight: 600;"><?= htmlspecialchars($r['equipement_nom']) ?></td>
                                <td style="font-size: 0.85rem;"><?= $r['date_debut'] ?> → <?= $r['date_fin'] ?></td>
                                <td><?= $duree ?> j</td>
                                <td style="font-weight: 600; color: var(--success);"><?= number_format($r['montant_total'], 2) ?> DT</td>
                                <td>
                                    <?php
                                    $s = $r['statut'];
                                    if ($s === 'en attente') echo '<span class="badge badge-maintenance">En attente</span>';
                                    elseif ($s === 'validée') echo '<span class="badge badge-rented">En cours</span>';
                                    elseif ($s === 'terminée') echo '<span class="badge badge-available">Terminée</span>';
                                    elseif ($s === 'annulée') echo '<span class="badge badge-damaged">Annulée</span>';
                                    ?>
                                </td>
                                <td style="white-space: nowrap;">
                                    <?php if ($r['statut'] !== 'annulée'): ?>
                                        <div style="display: flex; flex-direction: column; gap: 4px;">
                                            <a href="index.php?action=pdf_contract&id=<?= $r['id_location'] ?>" target="_blank" class="btn btn-outline" style="padding: 4px 10px; font-size: 0.78rem; border-color: #2563eb; color: #2563eb;">📄 Contrat</a>
                                            <a href="index.php?action=pdf_invoice&id=<?= $r['id_location'] ?>" target="_blank" class="btn btn-outline" style="padding: 4px 10px; font-size: 0.78rem; border-color: #10b981; color: #10b981;">🧾 Facture</a>
                                            <a href="index.php?action=pdf_receipt&id=<?= $r['id_location'] ?>" target="_blank" class="btn btn-outline" style="padding: 4px 10px; font-size: 0.78rem; border-color: #f59e0b; color: #f59e0b;">✅ Reçu</a>
                                        </div>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 0.8rem;">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align:center; padding: 32px; color: var(--text-muted);">Vous n'avez aucune demande de location. <a href="index.php?action=catalog">Parcourir le catalogue →</a></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
