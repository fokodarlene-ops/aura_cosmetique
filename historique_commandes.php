<?php
session_start();
include '../php/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

$id = $_SESSION['user_id'];

// Récupération de toutes les commandes
$stmt = $pdo->prepare("SELECT * FROM commandes WHERE utilisateur_id = ? ORDER BY date_commande DESC");
$stmt->execute([$id]);
$commandes = $stmt->fetchAll();

// Récupération infos utilisateur pour la sidebar
$stmt_user = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt_user->execute([$id]);
$user = $stmt_user->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Commandes | AURA</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
    :root {
        --rose:   #a36b77;
        --doux:   #c4909b;
        --creme:  #1a0e0a;
        --brun:   #2c1810;
        --gris:   #231208;
        --texte:  #f0e8e4;
        --muted:  rgba(240,232,228,0.45);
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

    /* ─── CONTENU ─── */
    .main-content {
        padding: 50px 60px;
        background: var(--creme);
    }

    .page-header {
        margin-bottom: 40px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    .page-header .left .eyebrow {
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

    .commande-count {
        font-size: 11px;
        color: var(--muted);
        letter-spacing: 1px;
        background: rgba(163,107,119,0.08);
        padding: 6px 16px;
        border-radius: 20px;
        border: 1px solid var(--border);
    }

    /* ─── LISTE COMMANDES ─── */
    .commandes-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .commande-card {
        background: var(--brun);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 25px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: border-color 0.3s, transform 0.3s;
    }

    .commande-card:hover {
        border-color: rgba(163,107,119,0.35);
        transform: translateX(4px);
    }

    .commande-left { flex: 2; }

    .commande-id {
        font-family: 'Cormorant Garamond', serif;
        font-size: 20px;
        font-style: italic;
        color: var(--doux);
        margin-bottom: 6px;
    }

    .commande-meta {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .commande-date {
        font-size: 12px;
        color: var(--muted);
    }

    .commande-total {
        font-size: 16px;
        color: var(--texte);
        font-weight: 500;
        flex: 1;
        text-align: center;
    }

    .commande-total span {
        font-family: 'Cormorant Garamond', serif;
        font-size: 20px;
        color: var(--doux);
    }

    .commande-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 12px;
    }

    /* ─── BADGES STATUT ─── */
    .status-badge {
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 10px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        font-weight: 500;
    }

    .status-en_attente,
    .status-en-attente  { background: rgba(163,107,119,0.12); color: var(--doux); border: 1px solid rgba(163,107,119,0.2); }
    .status-en_cours,
    .status-en-cours    { background: rgba(224,123,0,0.12);   color: #ffb74d;     border: 1px solid rgba(224,123,0,0.2); }
    .status-expedie,
    .status-expédié     { background: rgba(56,142,60,0.12);   color: #81c784;     border: 1px solid rgba(56,142,60,0.2); }
    .status-livre,
    .status-livré       { background: rgba(56,142,60,0.15);   color: #a5d6a7;     border: 1px solid rgba(56,142,60,0.2); }
    .status-annule,
    .status-annulé      { background: rgba(198,40,40,0.12);   color: #e57373;     border: 1px solid rgba(198,40,40,0.2); }

    .btn-details {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 16px;
        background: transparent;
        color: var(--muted);
        text-decoration: none;
        font-size: 10px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        border: 1px solid var(--border);
        border-radius: 20px;
        transition: all 0.3s;
    }
    .btn-details:hover { background: rgba(163,107,119,0.1); color: var(--doux); border-color: var(--doux); }

    /* ─── ÉTAT VIDE ─── */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: var(--brun);
        border: 1px solid var(--border);
        border-radius: 18px;
    }

    .empty-state .empty-icon {
        font-size: 3.5rem;
        display: block;
        margin-bottom: 20px;
    }

    .empty-state h2 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 28px;
        font-style: italic;
        color: var(--texte);
        margin-bottom: 12px;
    }

    .empty-state p {
        font-size: 13px;
        color: var(--muted);
        margin-bottom: 30px;
    }

    .btn-boutique {
        display: inline-block;
        padding: 12px 30px;
        background: var(--rose);
        color: white;
        text-decoration: none;
        border-radius: 25px;
        font-size: 11px;
        letter-spacing: 2px;
        text-transform: uppercase;
        transition: all 0.3s;
    }
    .btn-boutique:hover { background: #8a5a66; transform: translateY(-2px); }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 900px) {
        .dashboard { grid-template-columns: 1fr; }
        .sidebar { position: static; height: auto; }
        .main-content { padding: 30px 20px; }
        .commande-card { flex-direction: column; align-items: flex-start; gap: 15px; }
        .commande-right { align-items: flex-start; }
        .commande-total { text-align: left; }
        .page-header { flex-direction: column; align-items: flex-start; gap: 15px; }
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
            <a href="profil.php" class="menu-item">
                <span class="icon">🏠</span> Tableau de bord
            </a>
            <a href="edit_profil.php" class="menu-item">
                <span class="icon">👤</span> Mes Informations
            </a>
            <a href="gestion_adresses.php" class="menu-item">
                <span class="icon">📍</span> Mes Adresses
            </a>
            <a href="historique_commandes.php" class="menu-item active">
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
            <div class="left">
                <div class="eyebrow">Mon Compte</div>
                <h1>Mes Commandes</h1>
            </div>
            <span class="commande-count">
                <?php echo count($commandes); ?> commande<?php echo count($commandes) > 1 ? 's' : ''; ?>
            </span>
        </div>

        <?php if (empty($commandes)): ?>
            <div class="empty-state">
                <span class="empty-icon">🛍️</span>
                <h2>Aucune commande pour le moment</h2>
                <p>Découvrez notre collection et passez votre première commande.</p>
                <a href="boutique.php" class="btn-boutique">Découvrir la boutique</a>
            </div>

        <?php else: ?>
            <div class="commandes-list">
                <?php foreach ($commandes as $cmd):
                    $statut_class = 'status-' . strtolower(str_replace([' ', 'é', 'É'], ['_', 'e', 'E'], $cmd['statut']));
                ?>
                <div class="commande-card">
                    <div class="commande-left">
                        <div class="commande-id">
                            #AURA-<?php echo str_pad($cmd['id'], 4, '0', STR_PAD_LEFT); ?>
                        </div>
                        <div class="commande-meta">
                            <span class="commande-date">
                                📅 <?php echo date('d/m/Y à H:i', strtotime($cmd['date_commande'])); ?>
                            </span>
                        </div>
                    </div>

                    <div class="commande-total">
                        <span><?php echo number_format($cmd['total'], 2, ',', ' '); ?> €</span>
                    </div>

                    <div class="commande-right">
                        <span class="status-badge <?php echo $statut_class; ?>">
                            <?php echo htmlspecialchars($cmd['statut']); ?>
                        </span>
                        <a href="commande_details.php?id=<?php echo (int)$cmd['id']; ?>" class="btn-details">
                            Voir les détails →
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>
</div>

</body>
</html>