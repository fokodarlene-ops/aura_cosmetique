<?php
session_start();
include '../php/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

$commande_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$commande = null;

if ($commande_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM commandes WHERE id = ? AND utilisateur_id = ?");
    $stmt->execute([$commande_id, $_SESSION['user_id']]);
    $commande = $stmt->fetch();
}

if (!$commande) {
    header('Location: boutique.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merci pour votre commande | AURA</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    html, body {
        min-height: 100vh;
        font-family: 'Jost', sans-serif;
        background: #0a0608 !important;
        color: #f0e8e4;
        display: flex;
        flex-direction: column;
    }

    /* Halos décoratifs */
    body::before {
        content: '';
        position: fixed;
        top: -150px; left: 50%;
        transform: translateX(-50%);
        width: 600px; height: 400px;
        border-radius: 50%;
        background: radial-gradient(ellipse, rgba(163,107,119,0.12), transparent 60%);
        filter: blur(40px);
        pointer-events: none;
        z-index: 0;
    }

    body::after {
        content: '';
        position: fixed;
        bottom: -100px; right: -100px;
        width: 400px; height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(196,144,155,0.08), transparent 60%);
        filter: blur(30px);
        pointer-events: none;
        z-index: 0;
    }

    .confirmation-main {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 20px;
        position: relative;
        z-index: 1;
    }

    .confirmation-card {
        background: rgba(20,8,12,0.7);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(163,107,119,0.15);
        border-radius: 24px;
        padding: 55px 60px;
        max-width: 520px;
        width: 100%;
        text-align: center;
        box-shadow: 0 30px 80px rgba(0,0,0,0.5);
        position: relative;
        overflow: hidden;
    }

    /* Reflet haut de carte */
    .confirmation-card::before {
        content: '';
        position: absolute;
        top: 0; left: 15%; right: 15%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(196,144,155,0.3), transparent);
    }

    /* Icône succès */
    .check-icon {
        width: 65px; height: 65px;
        background: rgba(56,142,60,0.12);
        border: 1px solid rgba(56,142,60,0.25);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 26px;
        animation: popIn 0.5s cubic-bezier(0.4,0,0.2,1) forwards;
    }

    @keyframes popIn {
        from { transform: scale(0); opacity: 0; }
        to   { transform: scale(1); opacity: 1; }
    }

    .confirmation-card h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 32px;
        font-weight: 300;
        font-style: italic;
        color: #f0e8e4;
        margin-bottom: 12px;
        line-height: 1.2;
    }

    .confirmation-card .subtitle {
        font-size: 13px;
        color: rgba(240,232,228,0.4);
        line-height: 1.8;
        margin-bottom: 35px;
    }

    /* Détails commande */
    .commande-details {
        background: rgba(163,107,119,0.05);
        border: 1px solid rgba(163,107,119,0.1);
        border-radius: 14px;
        padding: 22px 25px;
        margin: 25px 0;
        text-align: left;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid rgba(163,107,119,0.06);
        font-size: 13px;
    }

    .detail-row:last-child {
        border-bottom: none;
        padding-top: 14px;
        margin-top: 4px;
    }

    .detail-row .detail-label {
        color: rgba(240,232,228,0.35);
        font-size: 12px;
        letter-spacing: 0.5px;
    }

    .detail-row .detail-value {
        color: #f0e8e4;
        font-size: 13px;
    }

    .detail-row.total .detail-label {
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: rgba(196,144,155,0.6);
    }

    .detail-row.total .detail-value {
        font-family: 'Cormorant Garamond', serif;
        font-size: 22px;
        font-style: italic;
        color: #c4909b;
    }

    /* Boutons */
    .btn-boutique {
        display: inline-block;
        margin-top: 10px;
        padding: 14px 35px;
        background: #a36b77;
        color: white;
        text-decoration: none;
        border-radius: 25px;
        font-size: 11px;
        letter-spacing: 3px;
        text-transform: uppercase;
        transition: all 0.3s;
        box-shadow: 0 6px 20px rgba(163,107,119,0.3);
    }
    .btn-boutique:hover { background: #8a5a66; transform: translateY(-2px); box-shadow: 0 10px 28px rgba(163,107,119,0.4); }

    .btn-profil {
        display: inline-block;
        margin-top: 15px;
        color: rgba(196,144,155,0.6);
        text-decoration: none;
        font-size: 12px;
        letter-spacing: 1px;
        border-bottom: 1px solid rgba(196,144,155,0.2);
        padding-bottom: 2px;
        transition: color 0.3s;
    }
    .btn-profil:hover { color: #c4909b; }

    @media (max-width: 600px) {
        .confirmation-card { padding: 40px 25px; }
        .confirmation-card h1 { font-size: 26px; }
    }
    </style>
</head>
<body>

<?php include '../php/views/templates/header.php'; ?>

<div class="confirmation-main">
    <div class="confirmation-card">

        <div class="check-icon">✅</div>

        <h1>Merci pour votre commande !</h1>
        <p class="subtitle">
            Votre rituel AURA est en cours de préparation.<br>
            Vous recevrez bientôt un e-mail de confirmation.
        </p>

        <div class="commande-details">
            <div class="detail-row">
                <span class="detail-label">Numéro de commande</span>
                <span class="detail-value">#AURA-<?php echo str_pad($commande['id'], 4, '0', STR_PAD_LEFT); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date</span>
                <span class="detail-value"><?php echo date('d/m/Y à H:i', strtotime($commande['date_commande'])); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Statut</span>
                <span class="detail-value" style="color:#c4909b;"><?php echo htmlspecialchars($commande['statut']); ?></span>
            </div>
            <div class="detail-row total">
                <span class="detail-label">Total réglé</span>
                <span class="detail-value"><?php echo number_format($commande['total'], 2, ',', ' '); ?> €</span>
            </div>
        </div>

        <a href="boutique.php" class="btn-boutique">Retourner à la boutique</a>
        <br>
        <a href="historique_commandes.php" class="btn-profil">Voir mes commandes →</a>

    </div>
</div>

<?php include '../php/views/templates/footer.php'; ?>

</body>
</html>