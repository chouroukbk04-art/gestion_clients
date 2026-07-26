<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/database.php';

// إضافة عضو جديد
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter'])) {
    $sql = "INSERT INTO membre (nom_membre, fonction, email, telephone) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['nom_membre'], 
        $_POST['fonction'], 
        $_POST['email'], 
        $_POST['telephone']
    ]);
    $success = "✅ Membre ajouté avec succès";
}

// حذف عضو
if(isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM membre WHERE id = ?");
    $stmt->execute([$_GET['supprimer']]);
    header("Location: membre.php");
    exit();
}

// جلب جميع الأعضاء
$membres = $pdo->query("SELECT * FROM membre ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Membres</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f7fa; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; }
        .btn-back { display: inline-block; margin-bottom: 20px; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; }
        .form-card { background: #f8f9fa; padding: 25px; border-radius: 10px; margin-bottom: 30px; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px; }
        .form-card input { padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-submit { background: #28a745; color: white; border: none; padding: 10px 30px; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        tr:hover { background: #f5f5f5; }
        .btn-supprimer { color: red; text-decoration: none; margin-left: 10px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        h2, h3 { margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="../dashboard.php" class="btn-back">← Retour au menu</a>
        <h2>👤 Gestion des Membres</h2>
        
        <?php if(isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="form-card">
            <h3>➕ Ajouter un membre</h3>
            <form method="POST">
                <div class="form-row">
                    <input type="text" name="nom_membre" placeholder="Nom complet" required>
                    <input type="text" name="fonction" placeholder="Fonction / Poste">
                </div>
                <div class="form-row">
                    <input type="email" name="email" placeholder="Email">
                    <input type="tel" name="telephone" placeholder="Téléphone">
                </div>
                <button type="submit" name="ajouter" class="btn-submit">➕ Ajouter</button>
            </form>
        </div>
        
        <div class="table-container">
            <h3>📋 Liste des membres</h3>
            <table>
                <thead>
                    <tr><th>ID</th><th>Nom</th><th>Fonction</th><th>Email</th><th>Téléphone</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach($membres as $membre): ?>
                    <tr>
                        <td><?php echo $membre['id']; ?></td>
                        <td><?php echo htmlspecialchars($membre['nom_membre']); ?></td>
                        <td><?php echo htmlspecialchars($membre['fonction']); ?></td>
                        <td><?php echo $membre['email']; ?></td>
                        <td><?php echo $membre['telephone']; ?></td>
                        <td><a href="?supprimer=<?php echo $membre['id']; ?>" class="btn-supprimer" onclick="return confirm('Supprimer ce membre ?')">🗑️ Supprimer</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>