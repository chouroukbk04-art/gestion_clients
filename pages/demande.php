<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/database.php';

// إضافة طلب جديد
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter'])) {
    $sql = "INSERT INTO demande (date_demande, code_client, description, statut) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['date_demande'], 
        $_POST['code_client'], 
        $_POST['description'], 
        $_POST['statut']
    ]);
    $success = "✅ Demande ajoutée avec succès";
}

// تحديث حالة الطلب
if(isset($_GET['statut']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE demande SET statut = ? WHERE id = ?");
    $stmt->execute([$_GET['statut'], $_GET['id']]);
    header("Location: demande.php");
    exit();
}

// حذف طلب
if(isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM demande WHERE id = ?");
    $stmt->execute([$_GET['supprimer']]);
    header("Location: demande.php");
    exit();
}

// جلب العملاء
$clients = $pdo->query("SELECT code_client, nom_client FROM clients ORDER BY nom_client")->fetchAll();

// جلب جميع الطلبات
$demandes = $pdo->query("SELECT d.*, c.nom_client FROM demande d 
                          LEFT JOIN clients c ON d.code_client = c.code_client 
                          ORDER BY d.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demandes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f7fa; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; }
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
        .btn-approuver { color: green; text-decoration: none; margin-right: 10px; }
        .btn-refuser { color: orange; text-decoration: none; margin-right: 10px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        h2, h3 { margin-bottom: 15px; }
        textarea { width: 100%; resize: vertical; }
        .statut {
            padding: 4px 8px;
            border-radius: 4px;
            color: white;
            font-weight: bold;
            text-align: center;
            display: inline-block;
        }
        .statut-attente { background-color: #ffc107; }
        .statut-approuve { background-color: #28a745; }
        .statut-refuse { background-color: #dc3545; }
        .actions {
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="../dashboard.php" class="btn-back">← Retour au menu</a>
        <h2>📝 Gestion des Demandes</h2>
        
        <?php if(isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="form-card">
            <h3>➕ Ajouter une demande</h3>
            <form method="POST">
                <div class="form-row">
                    <input type="date" name="date_demande" placeholder="Date demande" required>
                    <select name="code_client" required>
                        <option value="">Sélectionner un client</option>
                        <?php foreach($clients as $client): ?>
                            <option value="<?php echo $client['code_client']; ?>">
                                <?php echo htmlspecialchars($client['nom_client']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <select name="statut">
                        <option value="en attente">En attente</option>
                        <option value="approuvé">Approuvé</option>
                        <option value="refusé">Refusé</option>
                    </select>
                </div>
                <textarea name="description" rows="3" placeholder="Description de la demande..."></textarea>
                <button type="submit" name="ajouter" class="btn-submit">➕ Ajouter</button>
            </form>
        </div>
        
        <div class="table-container">
            <h3>📋 Liste des demandes</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Description</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($demandes as $demande): 
                        $classe_statut = '';
                        if($demande['statut'] == 'en attente') {
                            $classe_statut = 'statut-attente';
                        } elseif($demande['statut'] == 'approuvé') {
                            $classe_statut = 'statut-approuve';
                        } elseif($demande['statut'] == 'refusé') {
                            $classe_statut = 'statut-refuse';
                        }
                    ?>
                    <tr>
                        <td><?php echo $demande['id']; ?></td>
                        <td><?php echo $demande['date_demande']; ?></td>
                        <td><?php echo htmlspecialchars($demande['nom_client']); ?></td>
                        <td><?php echo htmlspecialchars($demande['description']); ?></td>
                        <td><span class="statut <?php echo $classe_statut; ?>"><?php echo $demande['statut']; ?></span></td>
                        <td class="actions">
                            <?php if($demande['statut'] == 'en attente'): ?>
                                <a href="?statut=approuvé&id=<?php echo $demande['id']; ?>" class="btn-approuver" onclick="return confirm('Approuver cette demande ?')">✅ Approuver</a>
                                <a href="?statut=refusé&id=<?php echo $demande['id']; ?>" class="btn-refuser" onclick="return confirm('Refuser cette demande ?')">❌ Refuser</a>
                            <?php endif; ?>
                            <a href="?supprimer=<?php echo $demande['id']; ?>" class="btn-supprimer" onclick="return confirm('Supprimer cette demande ?')">🗑️ Supprimer</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>