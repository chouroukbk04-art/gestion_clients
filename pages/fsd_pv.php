<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/database.php';

// إضافة تقرير FSD جديد
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter'])) {
    $sql = "INSERT INTO fsd_pv (code_fsd, date_fsd, code_client, nom_sdr, stru_sdr, date_psg, res_tst, obs_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['code_fsd'], 
        $_POST['date_fsd'], 
        $_POST['code_client'], 
        $_POST['nom_sdr'], 
        $_POST['stru_sdr'], 
        $_POST['date_psg'], 
        $_POST['res_tst'], 
        $_POST['obs_at']
    ]);
    $success = "✅ FSD/PV ajouté avec succès";
}

// حذف تقرير
if(isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM fsd_pv WHERE id = ?");
    $stmt->execute([$_GET['supprimer']]);
    header("Location: fsd_pv.php");
    exit();
}

// جلب العملاء
$clients = $pdo->query("SELECT code_client, nom_client FROM clients ORDER BY nom_client")->fetchAll();

// جلب جميع تقارير FSD
$fsds = $pdo->query("SELECT f.*, c.nom_client FROM fsd_pv f 
                      LEFT JOIN clients c ON f.code_client = c.code_client 
                      ORDER BY f.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>FSD / PV</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f7fa; }
        .container { max-width: 1400px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; }
        .btn-back { display: inline-block; margin-bottom: 20px; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; }
        .form-card { background: #f8f9fa; padding: 25px; border-radius: 10px; margin-bottom: 30px; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px; }
        .form-card input, .form-card select, .form-card textarea { padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-submit { background: #28a745; color: white; border: none; padding: 10px 30px; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        tr:hover { background: #f5f5f5; }
        .btn-supprimer { color: red; text-decoration: none; margin-left: 10px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        h2, h3 { margin-bottom: 15px; }
        textarea { width: 100%; resize: vertical; }
        .impression { background: #17a2b8; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <a href="../dashboard.php" class="btn-back">← Retour au menu</a>
        <h2>📄 FSD / Procès-Verbal</h2>
        
        <?php if(isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="form-card">
            <h3>➕ Ajouter un FSD/PV</h3>
            <form method="POST">
                <div class="form-row">
                    <input type="text" name="code_fsd" placeholder="Code FSD">
                    <input type="date" name="date_fsd" placeholder="Date FSD">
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
                    <input type="text" name="nom_sdr" placeholder="Nom SDR">
                    <input type="text" name="stru_sdr" placeholder="Structure SDR">
                </div>
                <div class="form-row">
                    <input type="date" name="date_psg" placeholder="Date PSG">
                </div>
                <textarea name="res_tst" rows="3" placeholder="Résultat des tests..."></textarea>
                <textarea name="obs_at" rows="2" placeholder="Observations..."></textarea>
                <button type="submit" name="ajouter" class="btn-submit">➕ Ajouter</button>
            </form>
        </div>
        
        <div class="table-container">
            <h3>📋 Liste des FSD/PV</h3>
            <table>
                <thead>
                    <tr><th>ID</th><th>Code FSD</th><th>Date FSD</th><th>Client</th><th>Nom SDR</th><th>Structure</th><th>Date PSG</th><th>Résultats</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach($fsds as $fsd): ?>
                    <tr>
                        <td><?php echo $fsd['id']; ?></td>
                        <td><?php echo $fsd['code_fsd']; ?></td>
                        <td><?php echo $fsd['date_fsd']; ?></td>
                        <td><?php echo htmlspecialchars($fsd['nom_client']); ?></td>
                        <td><?php echo htmlspecialchars($fsd['nom_sdr']); ?></td>
                        <td><?php echo htmlspecialchars($fsd['stru_sdr']); ?></td>
                        <td><?php echo $fsd['date_psg']; ?></td>
                        <td><?php echo substr(htmlspecialchars($fsd['res_tst']), 0, 30); ?>...</td>
                        <td><a href="?supprimer=<?php echo $fsd['id']; ?>" class="btn-supprimer" onclick="return confirm('Supprimer ce FSD ?')">🗑️</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>