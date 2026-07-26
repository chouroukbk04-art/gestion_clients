<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard_new.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Gestion Entreprise</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            width: 400px;
        }
        .login-box h2 { text-align: center; margin-bottom: 30px; color: #333; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: bold; }
        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .register-link { text-align: center; margin-top: 20px; }
        .register-link a { color: #667eea; text-decoration: none; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>🔐 Gestion Entreprise</h2>
        <?php if(isset($_GET['error'])): ?>
            <div class="error">Email ou mot de passe incorrect</div>
        <?php endif; ?>
        <form action="auth/login.php" method="POST">
            <div class="input-group">
                <label>📧 Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="input-group">
                <label>🔒 Mot de passe</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-login">Se connecter</button>
            <p class="register-link">
                Pas de compte ? <a href="auth/register.php">Créer un compte</a>
            </p>
        </form>
    </div>
</body>
</html>