<?php
session_start();
include '../php/db.php';

if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: admin_login.php');
    exit();
}

// Récupération des commandes
$commandes = $pdo->query("SELECT c.*, u.nom as client_nom FROM commandes c
    JOIN utilisateurs u ON c.utilisateur_id = u.id
    ORDER BY c.date_commande DESC")->fetchAll();

$total_commandes = count($commandes);
$total_revenus   = array_sum(array_column($commandes, 'total'));
$en_cours        = count(array_filter($commandes, fn($c) => strtolower($c['statut']) === 'en attente'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes | AURA Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    html, body {
        height: 100%;
        font-family: 'Jost', sans-serif;
        background: #0a0608;
        color: #f0e8e4;
    }

    .dashboard {
        display: grid;
        grid-template-columns: 220px 1fr;
        min-height: 100vh;
    }

    /* ─── SIDEBAR ─── */
    .sidebar {
        background: rgba(15,5,10,0.95);
        border-right: 1px solid rgba(163,107,119,0.1);
        padding: 35px 20px;
        display: flex;
        flex-direction: column;
        position: sticky;
        top: 0;
        height: 100vh;
    }

    .sidebar-logo {
        font-family: 'Cormorant Garamond', serif;
        font-size: 20px;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: #f0e8e4;
        margin-bottom: 4px;
    }

    .sidebar-sub {
        font-size: 9px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(196,144,155,0.4);
        margin-bottom: 40px;
    }

    .sidebar-nav { flex: 1; display: flex; flex-direction: column; gap: 4px; }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 11px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: rgba(240,232,228,0.3);
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
    }
    .nav-item:hover { background: rgba(163,107,119,0.08); color: rgba(240,232,228,0.6); }
    .nav-item.active { background: rgba(163,107,119,0.12); color: #c4909b; border-left: 2px solid #c4909b; }
    .nav-icon { font-size: 14px; width: 18px; text-align: center; }

    .btn-voir-site {
        padding: 9px 20px;
        border: 1px solid rgba(163,107,119,0.25);
        background: transparent;
        color: rgba(240,232,228,0.4);
        border-radius: 20px;
        font-size: 10px;
        letter-spacing: 2px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: block;
        text-align: center;
        margin-bottom: 10px;
    }
    .btn-voir-site:hover { color: #c4909b; border-color: rgba(196,144,155,0.4); }

    .sidebar-deconnexion {
        font-size: 10px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: rgba(229,115,115,0.4);
        cursor: pointer;
        padding: 10px 14px;
        border: 1px solid rgba(198,40,40,0.15);
        border-radius: 8px;
        transition: all 0.3s;
        text-align: center;
        text-decoration: none;
        display: block;
    }
    .sidebar-deconnexion:hover { background: rgba(198,40,40,0.08); color: #e57373; }

    /* ─── CONTENU ─── */
    .main { padding: 45px; overflow-y: auto; }

    .main-header { margin-bottom: 35px; }
    .main-header h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 34px;
        font-weight: 300;
        font-style: italic;
        color: #f0e8e4;
        margin-bottom: 5px;
    }
    .main-header p {
        font-size: 9px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(196,144,155,0.4);
    }

    /* ─── STATS ─── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3,1fr);
        gap: 15px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: rgba(30,12,18,0.6);
        border: 1px solid rgba(163,107,119,0.1);
        border-radius: 14px;
        padding: 22px 24px;
        transition: all 0.3s;
    }
    .stat-card:hover { border-color: rgba(163,107,119,0.25); transform: translateY(-2px); }
    .stat-card .icon { font-size: 18px; margin-bottom: 10px; }
    .stat-card .label { font-size: 9px; letter-spacing: 2px; text-transform: uppercase; color: rgba(240,232,228,0.25); margin-bottom: 6px; }
    .stat-card .val { font-family: 'Cormorant Garamond', serif; font-size: 36px; font-style: italic; color: #c4909b; }

    /* ─── TABLE COMMANDES ─── */
    .section {
        background: rgba(20,8,12,0.6);
        border: 1px solid rgba(163,107,119,0.08);
        border-radius: 14px;
        overflow: hidden;
    }

    .section-head {
        padding: 18px 25px;
        border-bottom: 1px solid rgba(163,107,119,0.06);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .section-head h2 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 18px;
        font-style: italic;
        color: #f0e8e4;
    }

    .count {
        font-size: 11px;
        color: rgba(240,232,228,0.25);
        letter-spacing: 1px;
        background: rgba(163,107,119,0.08);
        padding: 4px 12px;
        border-radius: 20px;
    }

    table { width: 100%; border-collapse: collapse; }

    thead th {
        padding: 12px 20px;
        text-align: left;
        font-size: 9px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(196,144,155,0.5);
        font-weight: 400;
        border-bottom: 1px solid rgba(163,107,119,0.08);
        background: rgba(163,107,119,0.04);
    }

    tbody tr {
        border-bottom: 1px solid rgba(163,107,119,0.05);
        transition: background 0.2s;
    }
    tbody tr:hover { background: rgba(163,107,119,0.04); }
    tbody tr:last-child { border-bottom: none; }
    tbody td { padding: 15px 20px; font-size: 13px; color: rgba(240,232,228,0.65); }

    .td-id {
        font-family: 'Cormorant Garamond', serif;
        font-size: 16px;
        font-style: italic;
        color: #c4909b;
    }

    .td-date { color: rgba(240,232,228,0.3); font-size: 12px; }
    .td-client { color: #f0e8e4; font-weight: 400; }
    .td-total {
        font-family: 'Cormorant Garamond', serif;
        font-size: 17px;
        color: #f0e8e4;
    }

    /* ─── BADGES STATUT ─── */
    .badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 10px;
        letter-spacing: 1px;
        text-transform: uppercase;
        display: inline-block;
    }
    .badge-attente  { background: rgba(163,107,119,0.12); color: #c4909b; border: 1px solid rgba(163,107,119,0.2); }
    .badge-cours    { background: rgba(224,123,0,0.12);   color: #ffb74d; border: 1px solid rgba(224,123,0,0.2); }
    .badge-expedie  { background: rgba(56,142,60,0.12);   color: #81c784; border: 1px solid rgba(56,142,60,0.2); }
    .badge-livre    { background: rgba(56,142,60,0.15);   color: #a5d6a7; border: 1px solid rgba(56,142,60,0.2); }
    .badge-annule   { background: rgba(198,40,40,0.12);   color: #e57373; border: 1px solid rgba(198,40,40,0.2); }

    .btn-details {
        padding: 6px 14px;
        border: 1px solid rgba(163,107,119,0.2);
        background: transparent;
        color: rgba(240,232,228,0.4);
        border-radius: 15px;
        font-size: 10px;
        letter-spacing: 1px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
        font-family: 'Jost', sans-serif;
    }
    .btn-details:hover { color: #c4909b; border-color: rgba(196,144,155,0.4); }

    .empty-msg {
        font-family: 'Cormorant Garamond', serif;
        font-style: italic;
        color: rgba(240,232,228,0.2);
        text-align: center;
        padding: 50px;
        font-size: 16px;
    }

    @media (max-width: 900px) {
        .dashboard { grid-template-columns: 1fr; }
        .sidebar { position: static; height: auto; }
        .main { padding: 25px 20px; }
        .stats-grid { grid-template-columns: 1fr; }
    }
    </style>
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">AURA</div>
        <div class="sidebar-sub">Administration</div>

        <nav class="sidebar-nav">
            <a href="admin.php" class="nav-item">
                <span class="nav-icon">🏠</span> Dashboard
            </a>
            <a href="admin_commandes.php" class="nav-item active">
                <span class="nav-icon">📦</span> Commandes
            </a>
            <a href="boutique.php" class="nav-item">
                <span class="nav-icon">🧴</span> Voir le catalogue
            </a>
            <a href="contact.php" class="nav-item">
                <span class="nav-icon">💬</span> Messages
            </a>
        </nav>

        <a href="boutique.php" class="btn-voir-site">← Voir le site</a>
        <a href="../php/deconnexion.php" class="sidebar-deconnexion">Déconnexion</a>
    </aside>

    <!-- CONTENU -->
    <main class="main">

        <div class="main-header">
            <h1>Gestion des Commandes</h1>
            <p>Suivi & administration des achats clients</p>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">📦</div>
                <div class="label">Total commandes</div>
                <div class="val"><?php echo $total_commandes; ?></div>
            </div>
            <div class="stat-card">
                <div class="icon">💰</div>
                <div class="label">Revenus totaux</div>
                <div class="val"><?php echo number_format($total_revenus, 2, ',', ' '); ?> €</div>
            </div>
            <div class="stat-card">
                <div class="icon">⏳</div>
                <div class="label">En attente</div>
                <div class="val"><?php echo $en_cours; ?></div>
            </div>
        </div>

        <!-- Tableau commandes -->
        <div class="section">
            <div class="section-head">
                <h2>Toutes les commandes</h2>
                <span class="count"><?php echo $total_commandes; ?> résultat<?php echo $total_commandes > 1 ? 's' : ''; ?></span>
            </div>

            <?php if (empty($commandes)): ?>
                <p class="empty-msg">Aucune commande pour le moment...</p>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Date</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commandes as $cmd):
                        $statut = strtolower(str_replace([' ', 'é', 'É'], ['_', 'e', 'E'], $cmd['statut']));
                        $badge_class = match(true) {
                            str_contains($statut, 'attente') => 'badge-attente',
                            str_contains($statut, 'cours')   => 'badge-cours',
                            str_contains($statut, 'expedie') => 'badge-expedie',
                            str_contains($statut, 'livre')   => 'badge-livre',
                            str_contains($statut, 'annule')  => 'badge-annule',
                            default => 'badge-attente'
                        };
                    ?>
                    <tr>
                        <td><span class="td-id">#<?php echo str_pad($cmd['id'], 4, '0', STR_PAD_LEFT); ?></span></td>
                        <td>
                            <span class="td-date"><?php echo date('d/m/Y', strtotime($cmd['date_commande'])); ?></span><br>
                            <span style="font-size:11px;color:rgba(240,232,228,0.2);"><?php echo date('H:i', strtotime($cmd['date_commande'])); ?></span>
                        </td>
                        <td class="td-client"><?php echo htmlspecialchars($cmd['client_nom']); ?></td>
                        <td class="td-total"><?php echo number_format($cmd['total'], 2, ',', ' '); ?> €</td>
                        <td><span class="badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($cmd['statut']); ?></span></td>
                        <td>
                            <a href="commande_details.php?id=<?php echo (int)$cmd['id']; ?>" class="btn-details">
                                Voir détails →
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

    </main>
</div>

</body>
</html>