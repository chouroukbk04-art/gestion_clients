<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/database.php';

// إضافة أمر مشروع جديد
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter'])) {
    $sql = "INSERT INTO ordre_projet (code_client, date_op, date_ex, des_op, charge_maj, objet, terrain, code_g, ns_mat, marque_modele, qte, reference_pv, resultat_tests) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['code_client'], $_POST['date_op'], $_POST['date_ex'], $_POST['des_op'], 
        $_POST['charge_maj'], $_POST['objet'], $_POST['terrain'], $_POST['code_g'],
        $_POST['ns_mat'], $_POST['marque_modele'], $_POST['qte'], $_POST['reference_pv'], 
        $_POST['resultat_tests']
    ]);
    $success = "✅ Ordre projet ajouté avec succès";
}

// حذف أمر مشروع
if(isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM ordre_projet WHERE id = ?");
    $stmt->execute([$_GET['supprimer']]);
    header("Location: ordre_projet.php");
    exit();
}

// جلب العملاء للقائمة المنسدلة
$clients = $pdo->query("SELECT code_client, nom_client FROM clients ORDER BY nom_client")->fetchAll();

// جلب جميع أوامر المشاريع مع اسم العميل
$ordres = $pdo->query("SELECT op.*, c.nom_client FROM ordre_projet op 
                        LEFT JOIN clients c ON op.code_client = c.code_client 
                        ORDER BY op.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ordre Projet</title>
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
    </style>
</head>
<body>
    <div class="container">
        <a href="../dashboard.php" class="btn-back">← Retour au menu</a>
        <h2>📊 Ordre Projet</h2>
        
        <?php if(isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="form-card">
            <h3>➕ Ajouter un ordre projet</h3>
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
                    <input type="date" name="date_op" placeholder="Date OP">
                    <input type="date" name="date_ex" placeholder="Date EX">
                </div>
                <div class="form-row">
                    <input type="text" name="des_op" placeholder="Description OP">
                    <input type="text" name="charge_maj" placeholder="Charge MAJ">
                    <input type="text" name="objet" placeholder="Objet">
                </div>
                <div class="form-row">
                    <input type="text" name="terrain" placeholder="Terrain">
                    <input type="text" name="code_g" placeholder="Code G">
                    <input type="text" name="ns_mat" placeholder="NS Mat">
                </div>
                <div class="form-row">
                    <input type="text" name="marque_modele" placeholder="Marque/Modèle">
                    <input type="number" name="qte" placeholder="Quantité">
                    <input type="text" name="reference_pv" placeholder="Référence PV">
                </div>
                <textarea name="resultat_tests" rows="3" placeholder="Résultat des tests..."></textarea>
                <button type="submit" name="ajouter" class="btn-submit">➕ Ajouter</button>
            </form>
        </div>
        
        <div class="table-container">
            <h3>📋 Liste des ordres projet</h3>
            <table>
                <thead>
                    <tr><th>ID</th><th>Date OP</th><th>Date EX</th><th>Client</th><th>Description</th><th>Marque/Modèle</th><th>Qté</th><th>Résultats</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach($ordres as $ordre): ?>
                    <tr>
                        <td><?php echo $ordre['id']; ?></td>
                        <td><?php echo $ordre['date_op']; ?></td>
                        <td><?php echo $ordre['date_ex']; ?></td>
                        <td><?php echo htmlspecialchars($ordre['nom_client']); ?></td>
                        <td><?php echo htmlspecialchars($ordre['des_op']); ?></td>
                        <td><?php echo htmlspecialchars($ordre['marque_modele']); ?></td>
                        <td><?php echo $ordre['qte']; ?></td>
                        <td><?php echo substr(htmlspecialchars($ordre['resultat_tests']), 0, 30); ?>...</td>
                        <td><a href="?supprimer=<?php echo $ordre['id']; ?>" class="btn-supprimer" onclick="return confirm('Supprimer cet ordre ?')">🗑️</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>