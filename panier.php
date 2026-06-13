<?php
session_start();
include '../php/views/templates/header.php';

$total = 0;
$nb_articles = 0;

if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $produit) {
        $prix_propre = floatval($produit['prix']);
        $qte = isset($produit['quantite']) ? (int)$produit['quantite'] : 1;
        $total += $prix_propre * $qte;
        $nb_articles += $qte;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier | AURA</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
    /* FORCE LE FOND SOMBRE — écrase auth.css */
    html, body {
        margin: 0 !important;
        padding: 0 !important;
        background: #1a0e0a !important;
        background-image: none !important;
        min-height: 100vh;
        font-family: 'Jost', sans-serif;
        color: #f0e8e4;
        display: block !important;
        justify-content: unset !important;
        align-items: unset !important;
    }

    .panier-main {
        max-width: 700px;
        margin: 60px auto;
        padding: 0 20px 80px;
    }

    .panier-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 52px;
        font-weight: 300;
        font-style: italic;
        color: #f0e8e4;
        text-align: center;
        margin-bottom: 8px;
        letter-spacing: 2px;
    }

    .panier-subtitle {
        text-align: center;
        color: rgba(196,144,155,0.7);
        font-size: 10px;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-bottom: 45px;
    }

    /* ─── CARTE PANIER ─── */
    .panier-card {
        background: rgba(44, 24, 16, 0.85);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        border: 1px solid rgba(163, 107, 119, 0.2);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
        overflow: hidden;
    }

    /* ─── LIGNE PRODUIT ─── */
    .panier-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 30px;
        border-bottom: 1px solid rgba(163, 107, 119, 0.1);
        transition: background 0.2s;
    }

    .panier-item:hover { background: rgba(163, 107, 119, 0.05); }

    .item-nom {
        flex: 2;
        font-size: 14px;
        color: #f0e8e4;
        font-weight: 400;
    }

    .item-qte {
        flex: 1;
        text-align: center;
        font-size: 12px;
        color: rgba(240,232,228,0.4);
        letter-spacing: 1px;
    }

    .item-prix {
        flex: 1;
        text-align: right;
        font-family: 'Cormorant Garamond', serif;
        font-size: 18px;
        font-style: italic;
        color: #c4909b;
        margin-right: 20px;
    }

    .btn-retirer {
        color: rgba(240,232,228,0.3);
        text-decoration: none;
        font-size: 11px;
        letter-spacing: 1px;
        border: 1px solid rgba(163,107,119,0.2);
        padding: 5px 12px;
        border-radius: 15px;
        transition: all 0.3s;
        white-space: nowrap;
        font-family: 'Jost', sans-serif;
    }

    .btn-retirer:hover {
        background: rgba(198, 40, 40, 0.1);
        color: #e57373;
        border-color: rgba(198, 40, 40, 0.3);
    }

    /* ─── FOOTER PANIER ─── */
    .panier-footer {
        padding: 25px 30px;
        background: rgba(163, 107, 119, 0.05);
        border-top: 1px solid rgba(163, 107, 119, 0.1);
    }

    .panier-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .panier-total .label {
        font-size: 10px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(240,232,228,0.4);
    }

    .panier-total .montant {
        font-family: 'Cormorant Garamond', serif;
        font-size: 32px;
        font-style: italic;
        color: #f0e8e4;
    }

    .livraison-info {
        font-size: 12px;
        color: rgba(240,232,228,0.4);
        text-align: center;
        margin-bottom: 20px;
        letter-spacing: 0.5px;
    }

    .livraison-info .offerte { color: #81c784; font-weight: 500; }
    .livraison-info .manque  { color: #c4909b; }

    /* ─── BOUTON COMMANDER ─── */
    .btn-commander {
        display: block;
        width: 100%;
        padding: 16px;
        background: #a36b77;
        color: white;
        text-decoration: none;
        text-align: center;
        border-radius: 12px;
        font-family: 'Jost', sans-serif;
        font-size: 11px;
        letter-spacing: 3px;
        text-transform: uppercase;
        transition: all 0.3s;
        margin-bottom: 15px;
        box-shadow: 0 6px 20px rgba(163, 107, 119, 0.3);
    }

    .btn-commander:hover {
        background: #8a5a66;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(163, 107, 119, 0.4);
    }

    .panier-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-vider {
        color: rgba(240,232,228,0.25);
        text-decoration: none;
        font-size: 11px;
        letter-spacing: 1px;
        border-bottom: 1px solid rgba(240,232,228,0.1);
        padding-bottom: 2px;
        transition: color 0.3s;
        font-family: 'Jost', sans-serif;
    }
    .btn-vider:hover { color: #e57373; }

    .btn-continuer {
        color: rgba(196,144,155,0.7);
        text-decoration: none;
        font-size: 11px;
        letter-spacing: 1px;
        border-bottom: 1px solid rgba(196,144,155,0.2);
        padding-bottom: 2px;
        transition: color 0.3s;
        font-family: 'Jost', sans-serif;
    }
    .btn-continuer:hover { color: #c4909b; }

    /* ─── PANIER VIDE ─── */
    .panier-vide {
        text-align: center;
        padding: 70px 30px;
    }

    .panier-vide .icon {
        font-size: 3.5rem;
        margin-bottom: 20px;
        display: block;
    }

    .panier-vide p {
        font-family: 'Cormorant Garamond', serif;
        font-style: italic;
        color: rgba(240,232,228,0.3);
        font-size: 1.2rem;
        margin-bottom: 30px;
    }

    .btn-decouvrir {
        display: inline-block;
        padding: 12px 30px;
        background: #a36b77;
        color: white;
        text-decoration: none;
        border-radius: 25px;
        font-family: 'Jost', sans-serif;
        font-size: 11px;
        letter-spacing: 2px;
        text-transform: uppercase;
        transition: all 0.3s;
    }
    .btn-decouvrir:hover { background: #8a5a66; transform: translateY(-2px); }

    @media (max-width: 600px) {
        .panier-item { flex-wrap: wrap; gap: 8px; padding: 15px 20px; }
        .item-nom { flex: 100%; }
        .panier-footer { padding: 20px; }
    }
    </style>
</head>
<body>

<div class="panier-main">

    <h1 class="panier-title">Votre Rituel</h1>
    <p class="panier-subtitle">
        <?php echo $nb_articles; ?> article<?php echo $nb_articles > 1 ? 's' : ''; ?>
    </p>

    <div class="panier-card">

        <?php if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])): ?>

            <?php foreach ($_SESSION['panier'] as $key => $produit): ?>
                <?php
                    $prix_propre = floatval($produit['prix']);
                    $qte = isset($produit['quantite']) ? (int)$produit['quantite'] : 1;
                    $sous_total = $prix_propre * $qte;
                ?>
                <div class="panier-item">
                    <span class="item-nom"><?php echo htmlspecialchars($produit['nom']); ?></span>
                    <span class="item-qte">x<?php echo $qte; ?></span>
                    <span class="item-prix"><?php echo number_format($sous_total, 2, ',', ' '); ?> €</span>
                    <a href="../php/supprimer_panier.php?index=<?php echo (int)$key; ?>"
                       class="btn-retirer"
                       onclick="return confirm('Retirer cet article ?')">
                        ✕ Retirer
                    </a>
                </div>
            <?php endforeach; ?>

            <div class="panier-footer">

                <div class="panier-total">
                    <span class="label">Total du rituel</span>
                    <span class="montant"><?php echo number_format($total, 2, ',', ' '); ?> €</span>
                </div>

                <p class="livraison-info">
                    <?php if ($total >= 50): ?>
                        <span class="offerte">🎁 Livraison offerte !</span>
                    <?php else: ?>
                        Plus que <span class="manque"><?php echo number_format(50 - $total, 2, ',', ' '); ?> €</span> pour la livraison offerte
                    <?php endif; ?>
                </p>

                <a href="../php/valider_commande.php" class="btn-commander">Commander maintenant</a>

                <div class="panier-actions">
                    <a href="../php/videpanier.php" class="btn-vider"
                       onclick="return confirm('Vider tout le panier ?')">
                        🗑️ Vider le panier
                    </a>
                    <a href="boutique.php" class="btn-continuer">← Continuer mes achats</a>
                </div>

            </div>

        <?php else: ?>
            <div class="panier-vide">
                <span class="icon">🛒</span>
                <p>Votre rituel est vide...</p>
                <a href="boutique.php" class="btn-decouvrir">Découvrir nos produits</a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include '../php/views/templates/footer.php'; ?>

</body>
</html>