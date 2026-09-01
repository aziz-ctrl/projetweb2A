<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - EQUIP RENT</title>
    <!-- Chargement du CSS global du projet -->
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
            max-width: 400px;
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
    </style>
</head>
<body>

<div class="auth-container">
    <div class="auth-logo">📦</div>
    <div class="auth-card">
        <div class="auth-header">
            <h1>Welcome Back</h1>
            <p>Sign in to your account</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger" style="margin-bottom: 1.5rem;">⚠ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if (isset($success) && $success === 'registered'): ?>
            <div class="alert" style="background: var(--success-bg); color: var(--success-text); border: 1px solid var(--success); margin-bottom: 1.5rem;">
                ✅ Account created successfully. You can now sign in.
            </div>
        <?php endif; ?>

        <!-- ============================================================
             FORMULAIRE SIGN IN (Connexion)
             ============================================================
             id="form-login-front" : cible utilisée par controle.js
             pour attacher la validation JavaScript.
             action : envoie les données vers UserController::login() via POST.
             La validation PHP côté serveur est toujours effectuée
             dans le Controller, indépendamment du JS.
        ============================================================ -->
        <form id="form-login-front" method="POST" action="index.php?action=login" class="auth-form">

            <!-- Champ Email : type="text" (la validation est gérée par controle.js) -->
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="text" name="email" class="form-control" placeholder="nom@exemple.com">
                <!-- Les messages d'erreur JS sont injectés ici dynamiquement
                     sous forme de <span class="error-message"> -->
            </div>

            <!-- Champ Mot de passe : type="password" masque la saisie -->
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="mot_de_passe" class="form-control" placeholder="••••••••">
            </div>

            <!-- Bouton de soumission : déclenche la validation JS avant envoi -->
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem; font-size: 1rem; margin-top: 1rem;">SIGN IN</button>
        </form>
        
        <div class="auth-footer">
            <span style="color: var(--text-muted);">Don't have an account?</span><br>
            <a href="index.php?action=register" class="auth-link">Create one</a>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="index.php?action=home" style="color: var(--text-muted); font-size: 0.8rem; text-decoration: none;">← Back to Home</a>
        </div>
    </div>
</div>

<!-- Chargement du fichier JavaScript central de validation.
     Il est placé en bas du body pour que le DOM soit déjà chargé
     quand controle.js cherche les éléments par leur ID. -->
<script src="view/js/controle.js"></script>
</body>
</html>
