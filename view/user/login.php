<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EQUIP RENT</title>
    <link rel="stylesheet" href="view/css/style.css">
</head>
<body>
    <div class="login-page">
        <!-- Visual section -->
        <div class="login-visual">
            <h1>EQUIP RENT<br>Equipment Rental</h1>
            <p>Manage. Rent. Track.<br>Votre plateforme SaaS professionnelle de gestion d'inventaire et de locations.</p>
        </div>
        
        <!-- Form section -->
        <div class="login-form-container">
            <div class="login-form-wrapper">
                <h2 class="login-title">Welcome Back</h2>
                <p class="login-subtitle">Connectez-vous pour accéder au système d'inventaire.</p>
                
                <?php if (isset($error)) echo "<div class='alert alert-danger'>⚠ " . htmlspecialchars($error) . "</div>"; ?>
                
                <form method="POST" action="index.php?action=login" class="form">
                    <div class="form-group">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" placeholder="nom@entreprise.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="mot_de_passe" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" style="width:100%; padding: 12px; font-size: 1rem;">LOGIN</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
