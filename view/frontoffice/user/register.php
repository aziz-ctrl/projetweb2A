<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - EQUIP RENT</title>
    <link rel="stylesheet" href="view/css/style.css">
    <style>
        body {
            background-color: var(--background);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .auth-container {
            width: 100%;
            max-width: 450px;
            padding: 2rem;
        }
        .auth-logo {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .auth-card {
            background: var(--surface);
            padding: 2.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
        }
        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .auth-header h1 {
            font-size: 1.5rem;
            color: var(--text);
            margin-bottom: 0.5rem;
        }
        .auth-header p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }
        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }
        .auth-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }
        .auth-link:hover {
            text-decoration: underline;
        }
        .form-row {
            display: flex;
            gap: 1rem;
        }
        .form-row > div {
            flex: 1;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="auth-logo">📦</div>
    <div class="auth-card">
        <div class="auth-header">
            <h1>Create Account</h1>
            <p>Join EQUIP RENT to rent equipments</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger" style="margin-bottom: 1.5rem;">⚠ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- ============================================================
             FORMULAIRE SIGN UP (Inscription)
             ============================================================
             id="form-register" : cible utilisée par controle.js
             pour attacher la validation JavaScript sur ce formulaire.
             action : envoie les données vers UserController::register() via POST.
             RÔLE : Jamais choisi ici. Il est forcé à 'client' côté PHP.
        ============================================================ -->
        <form id="form-register" method="POST" action="index.php?action=register" class="auth-form">
            <!-- Champs Prénom + Nom côte à côte (layout flex) -->
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">First Name</label>
                    <!-- type="text" : pas de validation HTML5, géré par controle.js -->
                    <input type="text" name="prenom" class="form-control" placeholder="John" value="<?= isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : '' ?>">
                    <!-- Erreur JS injéctée ici sous <span class="error-message"> -->
                </div>
                <div class="form-group">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="nom" class="form-control" placeholder="Doe" value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>">
                </div>
            </div>
            
            <!-- Champ Email : type="text" (pas type="email" pour éviter la validation native HTML5) -->
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="text" name="email" class="form-control" placeholder="john.doe@example.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
            </div>

            <!-- Champ Mot de passe : minimum 6 caractères (vérifié par JS + PHP) -->
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="mot_de_passe" class="form-control" placeholder="Min. 6 characters">
            </div>

            <!-- Confirmation du mot de passe : JS compare en temps réel avec le champ précédent -->
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_mot_de_passe" class="form-control" placeholder="Re-enter password">
            </div>

            <!-- Bouton : déclenche la validation JS. Si tout est valide, envoie au Controller PHP -->
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem; font-size: 1rem; margin-top: 1rem;">SIGN UP</button>
        </form>
        
        <div class="auth-footer">
            <span style="color: var(--text-muted);">Already have an account?</span><br>
            <a href="index.php?action=login" class="auth-link">Sign in here</a>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="index.php?action=home" style="color: var(--text-muted); font-size: 0.8rem; text-decoration: none;">← Back to Home</a>
        </div>
    </div>
</div>

<!-- controle.js chargé ici (après le DOM) pour initialiser initRegisterForm() -->
<script src="view/js/controle.js"></script>
</body>
</html>
