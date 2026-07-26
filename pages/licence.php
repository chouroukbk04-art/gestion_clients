<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/database.php';

// إضافة ترخيص جديد
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter'])) {
    $sql = "INSERT INTO licence (code_client, type_licence, date_debut, date_fin) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['code_client'], 
        $_POST['type_licence'], 
        $_POST['date_debut'], 
        $_POST['date_fin']
    ]);
    $success = "✅ Licence ajoutée avec succès";
}

// حذف ترخيص
if(isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM licence WHERE id = ?");
    $stmt->execute([$_GET['supprimer']]);
    header("Location: licence.php");
    exit();
}

// جلب العملاء
$clients = $pdo->query("SELECT code_client, nom_client FROM clients ORDER BY nom_client")->fetchAll();

// جلب جميع التراخيص
$licences = $pdo->query("SELECT l.*, c.nom_client FROM licence l 
                          LEFT JOIN clients c ON l.code_client = c.code_client 
                          ORDER BY l.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Licences</title>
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
        .expire { background: #ffebee; }
    </style>
</head>
<body>
    <div class="container">
        <a href="../dashboard.php" class="btn-back">← Retour au menu</a>
        <h2>📜 Gestion des Licences</h2>
        
        <?php if(isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="form-card">
            <h3>➕ Ajouter une licence</h3>
            <form method="POST">
                <div class="form-row">
                    <select name="code_client" required>
                        <option value="">Sélectionner un client</option>
                        <?php foreach($clients as $client): ?>
                            <option value="<?php echo $client['code_client']; ?>">
                                <?php echo htmlspecialchars($client['nom_client']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="type_licence" placeholder="Type de licence" required>
                </div>
                <div class="form-row">
                    <input type="date" name="date_debut" placeholder="Date début">
                    <input type="date" name="date_fin" placeholder="Date fin">
                </div>
                <button type="submit" name="ajouter" class="btn-submit">➕ Ajouter</button>
            </form>
        </div>
        
        <div class="table-container">
            <h3>📋 Liste des licences</h3>
            <table>
                <thead>
                    <tr><th>ID</th><th>Client</th><th>Type</th><th>Date début</th><th>Date fin</th><th>Statut</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach($licences as $licence): 
                        $aujourdhui = date('Y-m-d');
                        $est_expire = $licence['date_fin'] < $aujourdhui;
                    ?>
                        <tr class="<?php echo $est_expire ? 'expire' : ''; ?>">
                            <td><?php echo $licence['id']; ?></td>
                            <td><?php echo htmlspecialchars($licence['nom_client']); ?></td>
                            <td><?php echo htmlspecialchars($licence['type_licence']); ?></td>
                            <td><?php echo $licence['date_debut']; ?></td>
                            <td><?php echo $licence['date_fin']; ?></td>
                            <td><?php echo $est_expire ? '⚠️ Expirée' : '✅ Active'; ?></td>
                            <td><a href="?supprimer=<?php echo $licence['id']; ?>" class="btn-supprimer" onclick="return confirm('Supprimer cette licence ?')">🗑️ Supprimer</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>