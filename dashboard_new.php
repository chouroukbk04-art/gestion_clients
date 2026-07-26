<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
require_once 'config/database.php';

// Statistiques
$stats = [
    'clients' => $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn(),
    'projets' => $pdo->query("SELECT COUNT(*) FROM ordre_projet")->fetchColumn(),
    'membres' => $pdo->query("SELECT COUNT(*) FROM membre")->fetchColumn(),
    'demandes' => $pdo->query("SELECT COUNT(*) FROM demande")->fetchColumn(),
    'missions' => $pdo->query("SELECT COUNT(*) FROM ordre_mission")->fetchColumn(),
    'licences' => $pdo->query("SELECT COUNT(*) FROM licence")->fetchColumn(),
];

// Demandes par statut
$demandes_statut = $pdo->query("SELECT statut, COUNT(*) as nb FROM demande GROUP BY statut")->fetchAll();

// Projets par mois (6 derniers mois)
$projets_par_mois = $pdo->query("SELECT DATE_FORMAT(date_op, '%Y-%m') as mois, COUNT(*) as nb 
                                  FROM ordre_projet 
                                  WHERE date_op >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                                  GROUP BY DATE_FORMAT(date_op, '%Y-%m')
                                  ORDER BY mois ASC")->fetchAll();

// Top clients
$top_clients = $pdo->query("SELECT c.nom_client, COUNT(op.id) as nb_projets 
                            FROM clients c 
                            LEFT JOIN ordre_projet op ON c.code_client = op.code_client 
                            GROUP BY c.code_client 
                            ORDER BY nb_projets DESC 
                            LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Gestion Algérie Télécom</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="header">
    <div class="logo-container">
        <img src="assets/images/logo.png" alt="Algérie Télécom Logo" onerror="this.src='https://via.placeholder.com/50'">
        <h1>📡 Gestion des clients - Algérie Télécom</h1>
    </div>
    <div class="user-info">
        <span class="user-name">👋 <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
        <button id="themeToggle" class="btn-theme">🌙</button>
        <a href="auth/logout.php" class="logout-btn">🚪 Déconnexion</a>
    </div>
</div>

<!-- Indicateurs -->
<div class="dashboard-stats">
    <div class="stat-card"><div class="number"><?php echo $stats['clients']; ?></div><div class="label">👥 Clients</div></div>
    <div class="stat-card"><div class="number"><?php echo $stats['projets']; ?></div><div class="label">📊 Projets</div></div>
    <div class="stat-card"><div class="number"><?php echo $stats['membres']; ?></div><div class="label">👤 Membres</div></div>
    <div class="stat-card"><div class="number"><?php echo $stats['demandes']; ?></div><div class="label">📝 Demandes</div></div>
    <div class="stat-card"><div class="number"><?php echo $stats['missions']; ?></div><div class="label">✈️ Missions</div></div>
    <div class="stat-card"><div class="number"><?php echo $stats['licences']; ?></div><div class="label">📜 Licences</div></div>
</div>

<!-- Graphiques -->
<div class="charts-container">
    <div class="chart-card">
        <h3>📊 Demandes par statut</h3>
        <canvas id="statutChart"></canvas>
    </div>
    <div class="chart-card">
        <h3>📈 Projets par mois</h3>
        <canvas id="projetsChart"></canvas>
    </div>
    <div class="chart-card">
        <h3>🏆 Top 5 clients</h3>
        <canvas id="topClientsChart"></canvas>
    </div>
</div>

<!-- Menu d'accès rapide -->
<div class="menu-grid">
    <a href="pages/clients.php" class="menu-card"><div class="icon">👥</div><h3>CLIENTS</h3></a>
    <a href="pages/ordre_projet.php" class="menu-card"><div class="icon">📊</div><h3>ORDRE PROJET</h3></a>
    <a href="pages/membre.php" class="menu-card"><div class="icon">👤</div><h3>MEMBRE</h3></a>
    <a href="pages/ordre_mission.php" class="menu-card"><div class="icon">✈️</div><h3>ORDRE MISSION</h3></a>
    <a href="pages/bon_sortie.php" class="menu-card"><div class="icon">📤</div><h3>BON DE SORTIE</h3></a>
    <a href="pages/demande.php" class="menu-card"><div class="icon">📝</div><h3>DEMANDE</h3></a>
    <a href="pages/licence.php" class="menu-card"><div class="icon">📜</div><h3>LICENCE</h3></a>
    <a href="pages/fsd_pv.php" class="menu-card"><div class="icon">📄</div><h3>FSD / PV</h3></a>
    <a href="pages/conditions.php" class="menu-card"><div class="icon">⚙️</div><h3>CONDITIONS</h3></a>
</div>

<div class="footer">
    © 2024 - Gestion des clients - Algérie Télécom | Application de gestion professionnelle
</div>

<script>
// Graphique Demandes par statut
const statutCtx = document.getElementById('statutChart').getContext('2d');
const statutData = <?php 
    $labels = []; $data = [];
    foreach($demandes_statut as $s) {
        $labels[] = $s['statut'];
        $data[] = $s['nb'];
    }
    echo json_encode(['labels' => $labels, 'data' => $data]);
?>;
new Chart(statutCtx, {
    type: 'pie',
    data: { labels: statutData.labels, datasets: [{ data: statutData.data, backgroundColor: ['#0066CC', '#00A86B', '#FF6B6B'] }] }
});

// Graphique Projets par mois
const projetsCtx = document.getElementById('projetsChart').getContext('2d');
const projetsData = <?php 
    $labels = []; $data = [];
    foreach($projets_par_mois as $p) {
        $labels[] = $p['mois'];
        $data[] = $p['nb'];
    }
    echo json_encode(['labels' => $labels, 'data' => $data]);
?>;
new Chart(projetsCtx, {
    type: 'line',
    data: { labels: projetsData.labels, datasets: [{ label: 'Nombre de projets', data: projetsData.data, borderColor: '#0066CC', backgroundColor: 'rgba(0,102,204,0.1)', fill: true, tension: 0.3 }] }
});

// Graphique Top clients
const topCtx = document.getElementById('topClientsChart').getContext('2d');
const topData = <?php 
    $labels = []; $data = [];
    foreach($top_clients as $c) {
        $labels[] = $c['nom_client'];
        $data[] = $c['nb_projets'];
    }
    echo json_encode(['labels' => $labels, 'data' => $data]);
?>;
new Chart(topCtx, {
    type: 'bar',
    data: { labels: topData.labels, datasets: [{ label: 'Nombre de projets', data: topData.data, backgroundColor: '#00A86B', borderRadius: 10 }] },
    options: { responsive: true, maintainAspectRatio: true }
});

// Mode sombre
const savedTheme = localStorage.getItem('theme');
if (savedTheme === 'dark') {
    document.body.classList.add('dark-mode');
    document.getElementById('themeToggle').textContent = '☀️';
}
document.getElementById('themeToggle').addEventListener('click', function() {
    document.body.classList.toggle('dark-mode');
    if (document.body.classList.contains('dark-mode')) {
        this.textContent = '☀️';
        localStorage.setItem('theme', 'dark');
    } else {
        this.textContent = '🌙';
        localStorage.setItem('theme', 'light');
    }
});
</script>
</body>
</html>