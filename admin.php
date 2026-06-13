<?php
session_start();
include '../php/db.php';

// Sécurité : seul l'admin peut voir ça
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: admin_login.php');
    exit();
}

// Récupération des données
$messages        = $pdo->query("SELECT * FROM messages ORDER BY date_envoi DESC")->fetchAll();
$produits        = $pdo->query("SELECT * FROM produits ORDER BY id DESC")->fetchAll();
$nb_commandes    = $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn();
$nb_clients      = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'client'")->fetchColumn();
$nb_produits     = count($produits);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | AURA</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    html, body {
        height: 100%;
        font-family: 'Jost', sans-serif;
        background: #0a0608;
        color: #f0e8e4;
    }

    /* ─── LAYOUT GRID ─── */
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
        border: none;
        background: none;
        width: 100%;
        text-align: left;
    }

    .nav-item:hover { background: rgba(163,107,119,0.08); color: rgba(240,232,228,0.6); }

    .nav-item.active {
        background: rgba(163,107,119,0.12);
        color: #c4909b;
        border-left: 2px solid #c4909b;
    }

    .nav-icon { font-size: 14px; width: 18px; text-align: center; }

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
        margin-top: 15px;
    }
    .sidebar-deconnexion:hover { background: rgba(198,40,40,0.08); color: #e57373; }

    /* ─── CONTENU PRINCIPAL ─── */
    .main {
        padding: 45px;
        overflow-y: auto;
        background: #0a0608;
    }

    .main-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 35px;
    }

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
        display: inline-block;
    }
    .btn-voir-site:hover { color: #c4909b; border-color: rgba(196,144,155,0.4); }

    /* ─── ALERTES ─── */
    .alert {
        padding: 12px 18px;
        border-radius: 10px;
        margin-bottom: 25px;
        font-size: 13px;
    }
    .alert-success { background: rgba(56,142,60,0.12); color: #81c784; border: 1px solid rgba(56,142,60,0.2); }
    .alert-error   { background: rgba(198,40,40,0.1);  color: #e57373; border: 1px solid rgba(198,40,40,0.2); }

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

    /* ─── SECTIONS ─── */
    .section {
        background: rgba(20,8,12,0.6);
        border: 1px solid rgba(163,107,119,0.08);
        border-radius: 14px;
        margin-bottom: 20px;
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

    .section-head .count {
        font-size: 11px;
        color: rgba(240,232,228,0.25);
        letter-spacing: 1px;
    }

    .section-body { padding: 22px 25px; }

    /* ─── FORMULAIRE PRODUIT ─── */
    .form-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 2fr auto;
        gap: 15px;
        align-items: end;
    }

    .form-group label {
        display: block;
        font-size: 9px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(240,232,228,0.3);
        margin-bottom: 8px;
    }

    .form-group input {
        width: 100%;
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(163,107,119,0.18);
        border-radius: 8px;
        padding: 10px 14px;
        color: #f0e8e4;
        font-family: 'Jost', sans-serif;
        font-size: 13px;
        outline: none;
        transition: all 0.3s;
    }
    .form-group input:focus { border-color: rgba(196,144,155,0.5); background: rgba(255,255,255,0.05); }
    .form-group input::placeholder { color: rgba(240,232,228,0.2); }

    .btn-add {
        padding: 10px 22px;
        background: #a36b77;
        color: white;
        border: none;
        border-radius: 8px;
        font-family: 'Jost', sans-serif;
        font-size: 10px;
        letter-spacing: 2px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.3s;
        white-space: nowrap;
    }
    .btn-add:hover { background: #8a5a66; transform: translateY(-1px); }

    /* ─── TABLEAU ─── */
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
    }

    tbody tr {
        border-bottom: 1px solid rgba(163,107,119,0.05);
        transition: background 0.2s;
    }
    tbody tr:hover { background: rgba(163,107,119,0.04); }
    tbody tr:last-child { border-bottom: none; }

    tbody td { padding: 14px 20px; font-size: 13px; color: rgba(240,232,228,0.65); }

    .td-name {
        color: #f0e8e4;
        font-style: italic;
        font-family: 'Cormorant Garamond', serif;
        font-size: 16px;
    }
    .td-price { color: #c4909b; font-weight: 500; }
    .td-img { color: rgba(240,232,228,0.3); font-size: 12px; }

    .btn-del {
        padding: 5px 14px;
        border: 1px solid rgba(198,40,40,0.25);
        background: transparent;
        color: rgba(229,115,115,0.6);
        border-radius: 15px;
        font-size: 11px;
        cursor: pointer;
        font-family: 'Jost', sans-serif;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }
    .btn-del:hover { background: rgba(198,40,40,0.1); color: #e57373; }

    .btn-commandes {
        padding: 7px 16px;
        border: 1px solid rgba(163,107,119,0.25);
        background: transparent;
        color: rgba(240,232,228,0.4);
        border-radius: 20px;
        font-size: 10px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }
    .btn-commandes:hover { color: #c4909b; border-color: rgba(196,144,155,0.4); }

    .empty-msg {
        font-family: 'Cormorant Garamond', serif;
        font-style: italic;
        color: rgba(240,232,228,0.2);
        text-align: center;
        padding: 30px;
        font-size: 16px;
    }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 900px) {
        .dashboard { grid-template-columns: 1fr; }
        .sidebar { position: static; height: auto; }
        .main { padding: 25px 20px; }
        .stats-grid { grid-template-columns: 1fr; }
        .form-grid { grid-template-columns: 1fr; }
    }
    </style>
</head>
<body>

<div class="dashboard">

    <!-- ─── SIDEBAR ─── -->
    <aside class="sidebar">
        <div class="sidebar-logo">AURA</div>
        <div class="sidebar-sub">Administration</div>

        <nav class="sidebar-nav">
            <a href="admin.php" class="nav-item active">
                <span class="nav-icon">🏠</span> Dashboard
            </a>
            <a href="admin_commandes.php" class="nav-item">
                <span class="nav-icon">📦</span> Commandes
            </a>
            <a href="boutique.php" class="nav-item">
                <span class="nav-icon">🧴</span> Voir le catalogue
            </a>
            <a href="contact.php" class="nav-item">
                <span class="nav-icon">💬</span> Messages
            </a>
        </nav>

        <a href="boutique.php" class="btn-voir-site" style="margin-bottom:10px;">← Voir le site</a>
        <a href="../php/deconnexion.php" class="sidebar-deconnexion">Déconnexion</a>
    </aside>

    <!-- ─── CONTENU ─── -->
    <main class="main">

        <div class="main-header">
            <div>
                <h1>Dashboard</h1>
                <p>Bienvenue, gérez votre boutique</p>
            </div>
        </div>

        <!-- Alertes -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">✅ Produit ajouté avec succès !</div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'supprime'): ?>
            <div class="alert alert-success">✅ Produit supprimé avec succès !</div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'erreur'): ?>
            <div class="alert alert-error">❌ Une erreur est survenue.</div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">📦</div>
                <div class="label">Commandes</div>
                <div class="val"><?php echo $nb_commandes; ?></div>
            </div>
            <div class="stat-card">
                <div class="icon">👥</div>
                <div class="label">Clientes</div>
                <div class="val"><?php echo $nb_clients; ?></div>
            </div>
            <div class="stat-card">
                <div class="icon">🧴</div>
                <div class="label">Produits</div>
                <div class="val"><?php echo $nb_produits; ?></div>
            </div>
        </div>

        <!-- Ajouter un produit -->
        <div class="section">
            <div class="section-head">
                <h2>Ajouter un produit</h2>
            </div>
            <div class="section-body">
                <form action="../php/ajouter_produit.php" method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nom du produit</label>
                            <input type="text" name="nom" placeholder="Ex : Huile précieuse" required>
                        </div>
                        <div class="form-group">
                            <label>Prix (€)</label>
                            <input type="number" step="0.01" min="0.01" name="prix" placeholder="29.90" required>
                        </div>
                        <div class="form-group">
                            <label>Nom de l'image</label>
                            <input type="text" name="image" placeholder="Ex : huile.jpg" required>
                        </div>
                        <button type="submit" class="btn-add">+ Ajouter</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Catalogue produits -->
        <div class="section">
            <div class="section-head">
                <h2>Catalogue produits</h2>
                <span class="count"><?php echo $nb_produits; ?> produit<?php echo $nb_produits > 1 ? 's' : ''; ?></span>
            </div>
            <?php if (empty($produits)): ?>
                <p class="empty-msg">Aucun produit dans le catalogue.</p>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Nom du produit</th>
                        <th>Prix</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produits as $p): ?>
                    <tr>
                        <td class="td-name"><?php echo htmlspecialchars($p['nom']); ?></td>
                        <td class="td-price"><?php echo number_format($p['prix'], 2, ',', ' '); ?> €</td>
                        <td class="td-img"><?php echo htmlspecialchars($p['image']); ?></td>
                        <td>
                            <a href="../php/supprimer_produit.php?id=<?php echo (int)$p['id']; ?>"
                               class="btn-del"
                               onclick="return confirm('Supprimer ce produit ?')">
                                🗑️ Supprimer
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <!-- Messages clients -->
        <div class="section">
            <div class="section-head">
                <h2>Messages clients</h2>
                <a href="admin_commandes.php" class="btn-commandes">Voir les commandes →</a>
            </div>
            <?php if (empty($messages)): ?>
                <p class="empty-msg">Aucun message pour le moment.</p>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $m): ?>
                    <tr>
                        <td style="color:rgba(240,232,228,0.3);font-size:12px;">
                            <?php echo date('d/m/Y H:i', strtotime($m['date_envoi'])); ?>
                        </td>
                        <td><?php echo htmlspecialchars($m['nom']); ?></td>
                        <td style="color:#c4909b;"><?php echo htmlspecialchars($m['email']); ?></td>
                        <td><?php echo htmlspecialchars($m['message']); ?></td>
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