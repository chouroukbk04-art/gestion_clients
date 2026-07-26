<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/database.php';

// Ajouter un client
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter'])) {
    $sql = "INSERT INTO clients (nom_client, org_client, ville_client, tel_client, fax_client, email_client) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['nom_client'], $_POST['org_client'], $_POST['ville_client'],
                    $_POST['tel_client'], $_POST['fax_client'], $_POST['email_client']]);
    $success = "✅ Client ajouté avec succès";
}

// Supprimer
if(isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM clients WHERE code_client = ?");
    $stmt->execute([$_GET['supprimer']]);
    header("Location: clients_new.php");
    exit();
}

// Recherche
$search = isset($_GET['search']) ? $_GET['search'] : '';
if($search) {
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE nom_client LIKE ? OR org_client LIKE ? OR ville_client LIKE ? OR tel_client LIKE ? ORDER BY code_client DESC");
    $stmt->execute(["%$search%", "%$search%", "%$search%", "%$search%"]);
    $clients = $stmt->fetchAll();
} else {
    $clients = $pdo->query("SELECT * FROM clients ORDER BY code_client DESC")->fetchAll();
}

// Export Excel
if(isset($_GET['export_excel'])) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="clients_'.date('Y-m-d').'.xls"');
    echo "<table border='1'>";
    echo "<tr><th>Code</th><th>Nom</th><th>Organisation</th><th>Ville</th><th>Tél</th><th>Fax</th><th>Email</th></tr>";
    foreach($clients as $c) {
        echo "<tr>";
        echo "<td>".$c['code_client']."</td>";
        echo "<td>".$c['nom_client']."</td>";
        echo "<td>".$c['org_client']."</td>";
        echo "<td>".$c['ville_client']."</td>";
        echo "<td>".$c['tel_client']."</td>";
        echo "<td>".$c['fax_client']."</td>";
        echo "<td>".$c['email_client']."</td>";
        echo "</tr>";
    }
    echo "</table>";
    exit();
}

// Export PDF (nécessite la librairie, on fait un export HTML simple)
if(isset($_GET['export_pdf'])) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="clients_'.date('Y-m-d').'.html"');
    echo "<html><head><title>Liste des clients</title></head><body>";
    echo "<h1>Liste des clients - Algérie Télécom</h1>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>Code</th><th>Nom</th><th>Organisation</th><th>Ville</th><th>Tél</th><th>Email</th></tr>";
    foreach($clients as $c) {
        echo "<tr>";
        echo "<td>".$c['code_client']."</td>";
        echo "<td>".$c['nom_client']."</td>";
        echo "<td>".$c['org_client']."</td>";
        echo "<td>".$c['ville_client']."</td>";
        echo "<td>".$c['tel_client']."</td>";
        echo "<td>".$c['email_client']."</td>";
        echo "</tr>";
    }
    echo "</table></body></html>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Clients - Algérie Télécom</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <a href="../dashboard_new.php" class="btn-back">← Retour au tableau de bord</a>
    <h2>👥 Gestion des Clients</h2>
    
    <?php if(isset($success)): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <!-- Barre de recherche et export -->
    <div class="search-bar">
        <form method="GET" style="display: flex; gap: 15px; width: 100%;">
            <input type="text" name="search" class="search-input" placeholder="🔍 Rechercher par nom, organisation, ville ou téléphone..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn-search">🔍 Rechercher</button>
        </form>
        <div>
            <a href="?export_excel=1<?php echo $search ? '&search='.$search : ''; ?>" class="btn-export">📊 Exporter Excel</a>
            <a href="?export_pdf=1<?php echo $search ? '&search='.$search : ''; ?>" class="btn-export">📄 Exporter PDF</a>
        </div>
    </div>
    
    <!-- Formulaire ajout -->
    <div class="form-card">
        <h3>➕ Ajouter un client</h3>
        <form method="POST">
            <div class="form-row">
                <input type="text" name="nom_client" placeholder="Nom client" required>
                <input type="text" name="org_client" placeholder="Organisation">
            </div>
            <div class="form-row">
                <input type="text" name="ville_client" placeholder="Ville">
                <input type="text" name="tel_client" placeholder="Téléphone">
            </div>
            <div class="form-row">
                <input type="text" name="fax_client" placeholder="Fax">
                <input type="email" name="email_client" placeholder="Email">
            </div>
            <button type="submit" name="ajouter" class="btn-submit">➕ Ajouter</button>
        </form>
    </div>
    
    <!-- Tableau des clients -->
    <div class="table-container">
        <h3>📋 Liste des clients (<?php echo count($clients); ?> clients)</h3>
        <table>
            <thead>
                <tr><th>Code</th><th>Nom</th><th>Organisation</th><th>Ville</th><th>Tél</th><th>Email</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach($clients as $client): ?>
                <tr>
                    <td><?php echo $client['code_client']; ?></td>
                    <td><?php echo htmlspecialchars($client['nom_client']); ?></td>
                    <td><?php echo htmlspecialchars($client['org_client']); ?></td>
                    <td><?php echo htmlspecialchars($client['ville_client']); ?></td>
                    <td><?php echo $client['tel_client']; ?></td>
                    <td><?php echo $client['email_client']; ?></td>
                    <td>
                        <a href="?supprimer=<?php echo $client['code_client']; ?>" class="btn-delete" onclick="return confirm('Supprimer ce client ?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const savedTheme = localStorage.getItem('theme');
if (savedTheme === 'dark') document.body.classList.add('dark-mode');
</script>
</body>
</html>