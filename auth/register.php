<?php
session_start();
require_once '../config/database.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom_complet'];
    $email = $_POST['email'];
    // Utilisation de md5 au lieu de password_hash (moins sécurisé mais compatible)
    $password = md5($_POST['password']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom_complet, email, password) VALUES (?, ?, ?)");
        if($stmt->execute([$nom, $email, $password])) {
            header("Location: ../index.php?success=1");
            exit();
        }
    } catch(PDOException $e) {
        $error = "Cet email est déjà utilisé";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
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
        .register-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            width: 450px;
        }
        .register-box h2 { text-align: center; margin-bottom: 30px; color: #333; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: bold; }
        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .btn-register {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .login-link { text-align: center; margin-top: 20px; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>📝 Créer un compte</h2>
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="input-group">
                <label>👤 Nom complet</label>
                <input type="text" name="nom_complet" required>
            </div>
            <div class="input-group">
                <label>📧 Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="input-group">
                <label>🔒 Mot de passe</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-register">S'inscrire</button>
            <p class="login-link">
                Déjà un compte ? <a href="../index.php">Se connecter</a>
            </p>
        </form>
    </div>
</body>
</html>