<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande de Location - EQUIP RENT</title>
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
        <a href="index.php?action=my_rentals">Mes locations</a>
        <a href="index.php?action=logout" style="color: var(--danger-light);">Déconnexion</a>
    </div>
</nav>

<div class="content-wrapper" style="max-width: 600px; margin: 2rem auto; padding: 0 2rem;">
    <h1 style="font-size: 2rem; color: var(--text); margin-bottom: 2rem;">Nouvelle demande de location</h1>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger" style="margin-bottom: 1.5rem;">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Formulaire de location</div>
        </div>
        <div class="card-body">
            <form id="form-rental-request" method="POST" action="index.php?action=request_rental" class="form">
                <div class="form-group">
                    <label class="form-label">Équipement disponible</label>
                    <select name="id_equipement" class="form-select">
                        <option value="">-- Choisir un équipement --</option>
                        <?php foreach ($equipments as $e): ?>
                            <option value="<?= $e['id_equipement'] ?>"
                                <?= ((isset($_POST['id_equipement']) && $_POST['id_equipement'] == $e['id_equipement']) || (isset($equipment) && $equipment['id_equipement'] == $e['id_equipement'])) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($e['nom']) ?> — <?= $e['prix_journalier'] ?> DT/jour (<?= htmlspecialchars($e['nom_categorie']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="display: flex; gap: 16px;">
                    <div style="flex: 1;">
                        <label class="form-label">Date de début</label>
                        <input type="date" name="date_debut" class="form-control" value="<?= isset($_POST['date_debut']) ? htmlspecialchars($_POST['date_debut']) : date('Y-m-d') ?>">
                    </div>
                    <div style="flex: 1;">
                        <label class="form-label">Date de fin</label>
                        <input type="date" name="date_fin" class="form-control" value="<?= isset($_POST['date_fin']) ? htmlspecialchars($_POST['date_fin']) : date('Y-m-d', strtotime('+1 day')) ?>">
                    </div>
                </div>

                <div class="alert" style="background: var(--info-bg); color: var(--info-text); border: 1px solid var(--info); margin-bottom: 1.5rem;">
                    ℹ Le montant total sera calculé automatiquement selon le prix journalier et la durée choisie. La demande doit être validée par un agent.
                </div>

                <div class="form-actions mt-3">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Envoyer la demande</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="view/js/controle.js"></script>
</body>
</html>
