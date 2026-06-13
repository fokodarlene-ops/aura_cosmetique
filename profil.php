<?php
session_start();
include '../php/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

$id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: connexion.php');
    exit();
}

// Récupération des dernières commandes
$stmt_cmd = $pdo->prepare("SELECT * FROM commandes WHERE utilisateur_id = ? ORDER BY date_commande DESC LIMIT 3");
$stmt_cmd->execute([$id]);
$commandes_recentes = $stmt_cmd->fetchAll();

// Récupération adresse principale
$stmt_adr = $pdo->prepare("SELECT * FROM adresses WHERE utilisateur_id = ? LIMIT 1");
$stmt_adr->execute([$id]);
$adresse = $stmt_adr->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil | AURA</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
    :root {
        --rose:  #a36b77;
        --doux:  #c4909b;
        --creme: #1a0e0a;
        --brun:  #2c1810;
        --gris:  #231208;
        --texte: #f0e8e4;
        --muted: rgba(240,232,228,0.45);
        --border: rgba(163,107,119,0.18);
    }

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Jost', sans-serif;
        background: var(--creme);
        color: var(--texte);
        min-height: 100vh;
    }

    .dashboard {
        display: grid;
        grid-template-columns: 260px 1fr;
        min-height: 100vh;
    }

    /* ─── SIDEBAR ─── */
    .sidebar {
        background: var(--brun);
        border-right: 1px solid var(--border);
        padding: 40px 25px;
        position: sticky;
        top: 0;
        height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .sidebar-brand {
        font-family: 'Cormorant Garamond', serif;
        font-size: 20px;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--texte);
        margin-bottom: 8px;
    }

    .sidebar-sub {
        font-size: 10px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--doux);
        margin-bottom: 40px;
    }

    .sidebar-avatar {
        width: 60px; height: 60px;
        background: linear-gradient(145deg, var(--rose), var(--doux));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Cormorant Garamond', serif;
        font-size: 22px;
        color: white;
        font-style: italic;
        margin-bottom: 12px;
    }

    .sidebar-name {
        font-family: 'Cormorant Garamond', serif;
        font-size: 18px;
        color: var(--texte);
        font-style: italic;
        margin-bottom: 4px;
    }

    .sidebar-email {
        font-size: 11px;
        color: var(--muted);
        margin-bottom: 35px;
    }

    .sidebar-nav {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        text-decoration: none;
        color: var(--muted);
        border-radius: 10px;
        font-size: 12px;
        letter-spacing: 1px;
        text-transform: uppercase;
        transition: all 0.3s;
    }

    .menu-item:hover { background: rgba(163,107,119,0.1); color: var(--texte); }
    .menu-item.active { background: rgba(163,107,119,0.15); color: var(--doux); border-left: 2px solid var(--doux); }

    .menu-item .icon { font-size: 16px; width: 20px; text-align: center; }

    .sidebar-deconnexion {
        display: block;
        text-align: center;
        color: rgba(198,40,40,0.7);
        text-decoration: none;
        font-size: 11px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        padding: 10px;
        border: 1px solid rgba(198,40,40,0.2);
        border-radius: 8px;
        margin-top: 20px;
        transition: all 0.3s;
    }
    .sidebar-deconnexion:hover { background: rgba(198,40,40,0.1); color: #e57373; }

    /* ─── CONTENU PRINCIPAL ─── */
    .main-content {
        padding: 50px 60px;
        background: var(--creme);
    }

    .page-header {
        margin-bottom: 40px;
    }

    .page-header .eyebrow {
        font-size: 10px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--doux);
        margin-bottom: 10px;
    }

    .page-header h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 42px;
        font-weight: 300;
        font-style: italic;
        color: var(--texte);
    }

    /* ─── GRILLE CARTES ─── */
    .cards-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }

    .card {
        background: var(--brun);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 28px 30px;
        transition: border-color 0.3s;
    }
    .card:hover { border-color: rgba(163,107,119,0.35); }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--border);
    }

    .card-header h3 {
        font-size: 10px;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--doux);
    }

    .card-header a {
        font-size: 10px;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--muted);
        text-decoration: none;
        transition: color 0.3s;
    }
    .card-header a:hover { color: var(--doux); }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid rgba(163,107,119,0.07);
        font-size: 13px;
    }
    .info-row:last-child { border-bottom: none; }

    .info-row .label { color: var(--muted); font-size: 12px; }
    .info-row .value { color: var(--texte); font-weight: 400; }

    .btn-card {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 22px;
        background: rgba(163,107,119,0.12);
        color: var(--doux);
        text-decoration: none;
        font-size: 11px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        border-radius: 25px;
        border: 1px solid rgba(163,107,119,0.2);
        transition: all 0.3s;
    }
    .btn-card:hover { background: var(--rose); color: white; border-color: var(--rose); }

    /* ─── CARTE PLEINE LARGEUR ─── */
    .card-full {
        grid-column: span 2;
    }

    /* ─── COMMANDES ─── */
    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0;
        border-bottom: 1px solid rgba(163,107,119,0.07);
    }
    .order-item:last-child { border-bottom: none; }

    .order-id {
        font-family: 'Cormorant Garamond', serif;
        font-size: 17px;
        font-style: italic;
        color: var(--doux);
    }

    .order-date { font-size: 12px; color: var(--muted); margin-top: 3px; }

    .order-total {
        font-size: 15px;
        color: var(--texte);
        font-weight: 500;
    }

    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 10px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .status-en_attente { background: rgba(163,107,119,0.1); color: var(--doux); }
    .status-expedie    { background: rgba(56,142,60,0.15);   color: #81c784; }
    .status-livre      { background: rgba(56,142,60,0.15);   color: #81c784; }
    .status-annule     { background: rgba(198,40,40,0.12);   color: #e57373; }

    .empty-msg {
        font-family: 'Cormorant Garamond', serif;
        font-style: italic;
        color: var(--muted);
        font-size: 15px;
        padding: 20px 0;
    }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 900px) {
        .dashboard { grid-template-columns: 1fr; }
        .sidebar { position: static; height: auto; }
        .main-content { padding: 30px 20px; }
        .cards-grid { grid-template-columns: 1fr; }
        .card-full { grid-column: span 1; }
    }
    </style>
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">Aura</div>
        <div class="sidebar-sub">Espace personnel</div>

        <div class="sidebar-avatar">
            <?php echo strtoupper(mb_substr($user['nom'], 0, 1)); ?>
        </div>
        <div class="sidebar-name"><?php echo htmlspecialchars($user['nom']); ?></div>
        <div class="sidebar-email"><?php echo htmlspecialchars($user['email']); ?></div>

        <nav class="sidebar-nav">
            <a href="profil.php" class="menu-item active">
                <span class="icon">🏠</span> Tableau de bord
            </a>
            <a href="edit_profil.php" class="menu-item">
                <span class="icon">👤</span> Mes Informations
            </a>
            <a href="gestion_adresses.php" class="menu-item">
                <span class="icon">📍</span> Mes Adresses
            </a>
            <a href="historique_commandes.php" class="menu-item">
                <span class="icon">🛍️</span> Mes Commandes
            </a>
            <a href="mes_paiements.php" class="menu-item">
                <span class="icon">💳</span> Mes Paiements
            </a>
        </nav>

        <a href="../php/deconnexion.php" class="sidebar-deconnexion">Déconnexion</a>
    </aside>

    <!-- CONTENU -->
    <main class="main-content">

        <div class="page-header">
            <div class="eyebrow">Tableau de bord</div>
            <h1>Bienvenue, <?php echo htmlspecialchars($user['nom']); ?> ✨</h1>
        </div>

        <div class="cards-grid">

            <!-- INFOS PERSONNELLES -->
            <div class="card">
                <div class="card-header">
                    <h3>Mes Informations</h3>
                    <a href="edit_profil.php">Modifier →</a>
                </div>
                <div class="info-row">
                    <span class="label">Nom</span>
                    <span class="value"><?php echo htmlspecialchars($user['nom']); ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Email</span>
                    <span class="value"><?php echo htmlspecialchars($user['email']); ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Membre depuis</span>
                    <span class="value">2026</span>
                </div>
                <a href="edit_profil.php" class="btn-card">Modifier mon profil</a>
            </div>

            <!-- ADRESSE -->
            <div class="card">
                <div class="card-header">
                    <h3>Adresse Principale</h3>
                    <a href="gestion_adresses.php">Gérer →</a>
                </div>
                <?php if ($adresse): ?>
                    <div class="info-row">
                        <span class="label">Rue</span>
                        <span class="value"><?php echo htmlspecialchars($adresse['rue']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Ville</span>
                        <span class="value"><?php echo htmlspecialchars($adresse['code_postal'] . ' ' . $adresse['ville']); ?></span>
                    </div>
                <?php else: ?>
                    <p class="empty-msg">Aucune adresse enregistrée.</p>
                <?php endif; ?>
                <a href="gestion_adresses.php" class="btn-card">Gérer mes adresses</a>
            </div>

            <!-- COMMANDES RÉCENTES -->
            <div class="card card-full">
                <div class="card-header">
                    <h3>Commandes Récentes</h3>
                    <a href="historique_commandes.php">Voir tout →</a>
                </div>

                <?php if (empty($commandes_recentes)): ?>
                    <p class="empty-msg">Aucune commande pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($commandes_recentes as $cmd): ?>
                        <?php
                            $statut_class = 'status-' . strtolower(str_replace([' ', 'é'], ['_', 'e'], $cmd['statut']));
                        ?>
                        <div class="order-item">
                            <div>
                                <div class="order-id">#AURA-<?php echo str_pad($cmd['id'], 4, '0', STR_PAD_LEFT); ?></div>
                                <div class="order-date"><?php echo date('d/m/Y', strtotime($cmd['date_commande'])); ?></div>
                            </div>
                            <div class="order-total"><?php echo number_format($cmd['total'], 2, ',', ' '); ?> €</div>
                            <span class="status-badge <?php echo $statut_class; ?>">
                                <?php echo htmlspecialchars($cmd['statut']); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <a href="historique_commandes.php" class="btn-card" style="margin-top: 20px;">Voir tout l'historique</a>
            </div>

        </div>
    </main>
</div>

</body>
</html>