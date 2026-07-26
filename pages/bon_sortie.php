<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/database.php';

// إضافة إذن خروج جديد
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter'])) {
    $sql = "INSERT INTO bon_sortie (numero_bon, date_sortie, code_client, materiel, quantite) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['numero_bon'], 
        $_POST['date_sortie'], 
        $_POST['code_client'], 
        $_POST['materiel'], 
        $_POST['quantite']
    ]);
    $success = "✅ Bon de sortie ajouté avec succès";
}

// حذف إذن خروج
if(isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM bon_sortie WHERE id = ?");
    $stmt->execute([$_GET['supprimer']]);
    header("Location: bon_sortie.php");
    exit();
}

// جلب العملاء
$clients = $pdo->query("SELECT code_client, nom_client FROM clients ORDER BY nom_client")->fetchAll();

// جلب جميع أذونات الخروج
$bons = $pdo->query("SELECT bs.*, c.nom_client FROM bon_sortie bs 
                      LEFT JOIN clients c ON bs.code_client = c.code_client 
                      ORDER BY bs.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bon de Sortie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f7fa; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; }
        .btn-back { display: inline-block; margin-bottom: 20px; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; }
        .form-card { background: #f8f9fa; padding: 25px; border-radius: 10px; margin-bottom: 30px; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px; }
        .form-card input, .form-card select { padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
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
        <h2>📤 Bon de Sortie</h2>
        
        <?php if(isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="form-card">
            <h3>➕ Ajouter un bon de sortie</h3>
            <form method="POST">
                <div class="form-row">
                    <input type="text" name="numero_bon" placeholder="Numéro du bon" required>
                    <input type="date" name="date_sortie" placeholder="Date de sortie">
                </div>
                <div class="form-row">
                    <select name="code_client" required>
                        <option value="">Sélectionner un client</option>
                        <?php foreach($clients as $client): ?>
                            <option value="<?php echo $client['code_client']; ?>">
                                <?php echo htmlspecialchars($client['nom_client']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="materiel" placeholder="Matériel / Produit">
                    <input type="number" name="quantite" placeholder="Quantité">
                </div>
                <button type="submit" name="ajouter" class="btn-submit">➕ Ajouter</button>
            </form>
        </div>
        
        <div class="table-container">
            <h3>📋 Liste des bons de sortie</h3>
            <table>
                <thead>
                    <tr><th>ID</th><th>N° Bon</th><th>Date</th><th>Client</th><th>Matériel</th><th>Quantité</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach($bons as $bon): ?>
                    <tr>
                        <td><?php echo $bon['id']; ?></td>
                        <td><?php echo $bon['numero_bon']; ?></td>
                        <td><?php echo $bon['date_sortie']; ?></td>
                        <td><?php echo htmlspecialchars($bon['nom_client']); ?></td>
                        <td><?php echo htmlspecialchars($bon['materiel']); ?></td>
                        <td><?php echo $bon['quantite']; ?></td>
                        <td><a href="?supprimer=<?php echo $bon['id']; ?>" class="btn-supprimer" onclick="return confirm('Supprimer ce bon ?')">🗑️</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>