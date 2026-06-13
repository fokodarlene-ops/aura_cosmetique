<?php
session_start();
include '../php/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: connexion.php'); exit(); }
$id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM commandes WHERE utilisateur_id = ? ORDER BY date_commande DESC"); $stmt->execute([$id]); $paiements = $stmt->fetchAll();
$total_depense = array_sum(array_column($paiements, 'total'));
$nb = count($paiements);
$stmt_user = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?"); $stmt_user->execute([$id]); $user = $stmt_user->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Paiements | AURA</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html, body { min-height: 100vh; font-family: 'Jost', sans-serif; background: #0a0608 !important; color: #f0e8e4; }
    .dashboard { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
    .sidebar { background: rgba(15,5,10,0.98); border-right: 1px solid rgba(163,107,119,0.1); padding: 40px 25px; position: sticky; top: 0; height: 100vh; display: flex; flex-direction: column; }
    .sidebar-brand { font-family: 'Cormorant Garamond', serif; font-size: 20px; letter-spacing: 4px; text-transform: uppercase; color: #f0e8e4; margin-bottom: 8px; }
    .sidebar-sub { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: rgba(196,144,155,0.4); margin-bottom: 35px; }
    .sidebar-avatar { width: 55px; height: 55px; background: linear-gradient(145deg, #a36b77, #c4909b); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-family: 'Cormorant Garamond', serif; font-size: 20px; color: white; font-style: italic; margin-bottom: 10px; }
    .sidebar-name { font-family: 'Cormorant Garamond', serif; font-size: 17px; color: #f0e8e4; font-style: italic; margin-bottom: 4px; }
    .sidebar-email { font-size: 11px; color: rgba(240,232,228,0.3); margin-bottom: 30px; word-break: break-all; }
    .sidebar-nav { flex: 1; display: flex; flex-direction: column; gap: 4px; }
    .menu-item { display: flex; align-items: center; gap: 12px; padding: 11px 14px; text-decoration: none; color: rgba(240,232,228,0.3); border-radius: 10px; font-size: 11px; letter-spacing: 1px; text-transform: uppercase; transition: all 0.3s; }
    .menu-item:hover { background: rgba(163,107,119,0.08); color: rgba(240,232,228,0.6); }
    .menu-item.active { background: rgba(163,107,119,0.12); color: #c4909b; border-left: 2px solid #c4909b; }
    .menu-item .icon { font-size: 15px; width: 20px; text-align: center; }
    .sidebar-deconnexion { display: block; text-align: center; color: rgba(229,115,115,0.5); text-decoration: none; font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase; padding: 10px; border: 1px solid rgba(198,40,40,0.15); border-radius: 8px; margin-top: 15px; transition: all 0.3s; }
    .sidebar-deconnexion:hover { background: rgba(198,40,40,0.08); color: #e57373; }
    .main-content { padding: 50px 55px; background: #0a0608; }
    .page-header { margin-bottom: 35px; }
    .page-header .eyebrow { font-size: 10px; letter-spacing: 3px; text-transform: uppercase; color: rgba(196,144,155,0.5); margin-bottom: 8px; }
    .page-header h1 { font-family: 'Cormorant Garamond', serif; font-size: 36px; font-weight: 300; font-style: italic; color: #f0e8e4; }
    .stats-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 15px; margin-bottom: 30px; }
    .stat-card { background: rgba(20,8,12,0.7); border: 1px solid rgba(163,107,119,0.1); border-radius: 14px; padding: 22px 24px; transition: all 0.3s; }
    .stat-card:hover { border-color: rgba(163,107,119,0.25); }
    .stat-card .label { font-size: 9px; letter-spacing: 2px; text-transform: uppercase; color: rgba(240,232,228,0.25); margin-bottom: 8px; }
    .stat-card .val { font-family: 'Cormorant Garamond', serif; font-size: 28px; font-style: italic; color: #c4909b; }
    .section { background: rgba(20,8,12,0.7); border: 1px solid rgba(163,107,119,0.1); border-radius: 14px; overflow: hidden; }
    .section-head { padding: 18px 25px; border-bottom: 1px solid rgba(163,107,119,0.06); display: flex; justify-content: space-between; align-items: center; }
    .section-head h2 { font-family: 'Cormorant Garamond', serif; font-size: 18px; font-style: italic; color: #f0e8e4; }
    .section-head span { font-size: 11px; color: rgba(240,232,228,0.25); }
    table { width: 100%; border-collapse: collapse; }
    thead th { padding: 12px 22px; text-align: left; font-size: 9px; letter-spacing: 2px; text-transform: uppercase; color: rgba(196,144,155,0.5); font-weight: 400; border-bottom: 1px solid rgba(163,107,119,0.06); background: rgba(163,107,119,0.03); }
    tbody tr { border-bottom: 1px solid rgba(163,107,119,0.05); transition: background 0.2s; }
    tbody tr:hover { background: rgba(163,107,119,0.04); }
    tbody tr:last-child { border-bottom: none; }
    tbody td { padding: 15px 22px; font-size: 13px; color: rgba(240,232,228,0.65); }
    .td-id { font-family: 'Cormorant Garamond', serif; font-size: 16px; font-style: italic; color: #c4909b; }
    .td-montant { font-family: 'Cormorant Garamond', serif; font-size: 17px; color: #f0e8e4; }
    .td-statut { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; background: rgba(56,142,60,0.12); color: #81c784; border-radius: 20px; font-size: 9px; letter-spacing: 1px; text-transform: uppercase; border: 1px solid rgba(56,142,60,0.2); }
    .empty-msg { font-family: 'Cormorant Garamond', serif; font-style: italic; color: rgba(240,232,228,0.2); text-align: center; padding: 50px; font-size: 16px; }
    @media (max-width: 900px) { .dashboard { grid-template-columns: 1fr; } .sidebar { position: static; height: auto; } .main-content { padding: 30px 20px; } .stats-grid { grid-template-columns: 1fr; } table thead { display: none; } tbody tr { display: block; padding: 15px; margin-bottom: 10px; } tbody td { display: flex; justify-content: space-between; padding: 8px 5px; } tbody td::before { content: attr(data-label); font-size: 9px; text-transform: uppercase; letter-spacing: 1px; color: rgba(196,144,155,0.5); } }
    </style>
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <div class="sidebar-brand">Aura</div>
        <div class="sidebar-sub">Espace personnel</div>
        <div class="sidebar-avatar"><?php echo strtoupper(mb_substr($user['nom'], 0, 1)); ?></div>
        <div class="sidebar-name"><?php echo htmlspecialchars($user['nom']); ?></div>
        <div class="sidebar-email"><?php echo htmlspecialchars($user['email']); ?></div>
        <nav class="sidebar-nav">
            <a href="profil.php" class="menu-item"><span class="icon">🏠</span> Tableau de bord</a>
            <a href="edit_profil.php" class="menu-item"><span class="icon">👤</span> Mes Informations</a>
            <a href="gestion_adresses.php" class="menu-item"><span class="icon">📍</span> Mes Adresses</a>
            <a href="historique_commandes.php" class="menu-item"><span class="icon">🛍️</span> Mes Commandes</a>
            <a href="mes_paiements.php" class="menu-item active"><span class="icon">💳</span> Mes Paiements</a>
        </nav>
        <a href="../php/deconnexion.php" class="sidebar-deconnexion">Déconnexion</a>
    </aside>
    <main class="main-content">
        <div class="page-header">
            <div class="eyebrow">Mon Compte</div>
            <h1>Mes Paiements</h1>
        </div>
        <div class="stats-grid">
            <div class="stat-card"><div class="label">Total dépensé</div><div class="val"><?php echo number_format($total_depense, 2, ',', ' '); ?> €</div></div>
            <div class="stat-card"><div class="label">Commandes</div><div class="val"><?php echo $nb; ?></div></div>
            <div class="stat-card"><div class="label">Méthode</div><div class="val" style="font-size:16px;margin-top:5px;">💳 Carte</div></div>
        </div>
        <div class="section">
            <div class="section-head">
                <h2>Historique des paiements</h2>
                <span><?php echo $nb; ?> transaction<?php echo $nb > 1 ? 's' : ''; ?></span>
            </div>
            <?php if (empty($paiements)): ?>
                <p class="empty-msg">Aucun paiement enregistré.</p>
            <?php else: ?>
            <table>
                <thead><tr><th>N° Commande</th><th>Date</th><th>Méthode</th><th>Montant</th><th>Statut</th></tr></thead>
                <tbody>
                    <?php foreach ($paiements as $p): ?>
                    <tr>
                        <td data-label="N°"><span class="td-id">#AURA-<?php echo str_pad($p['id'], 4, '0', STR_PAD_LEFT); ?></span></td>
                        <td data-label="Date" style="color:rgba(240,232,228,0.35);font-size:12px;"><?php echo date('d/m/Y', strtotime($p['date_commande'])); ?></td>
                        <td data-label="Méthode" style="color:rgba(240,232,228,0.4);">💳 Carte bancaire</td>
                        <td data-label="Montant"><span class="td-montant"><?php echo number_format($p['total'], 2, ',', ' '); ?> €</span></td>
                        <td data-label="Statut"><span class="td-statut">✔ Confirmé</span></td>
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