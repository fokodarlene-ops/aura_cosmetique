<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nb_articles = 0;
if (isset($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $produit) {
        $nb_articles += isset($produit['quantite']) ? (int)$produit['quantite'] : 1;
    }
}
?>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

.top-bar {
    background: #a36b77;
    color: white;
    text-align: center;
    padding: 10px;
    font-family: 'Jost', sans-serif;
    font-size: 11px;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.site-header {
    background: rgba(26, 14, 10, 0.97);
    border-bottom: 1px solid rgba(163, 107, 119, 0.2);
    padding: 0 60px;
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    position: sticky;
    top: 0;
    z-index: 100;
    backdrop-filter: blur(12px);
}

.header-top {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 0;
    font-family: 'Jost', sans-serif;
    font-size: 11px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: rgba(240, 232, 228, 0.5);
    border-bottom: 1px solid rgba(163, 107, 119, 0.1);
}

.header-top a {
    text-decoration: none;
    color: rgba(240, 232, 228, 0.5);
    transition: color 0.3s;
}
.header-top a:hover { color: #c4909b; }

.logo-central {
    font-family: 'Cormorant Garamond', serif;
    font-size: 28px;
    color: #f0e8e4;
    text-decoration: none;
    margin: 16px 0 10px;
    letter-spacing: 6px;
    text-transform: uppercase;
    display: block;
    text-align: center;
    transition: color 0.3s;
}
.logo-central:hover { color: #c4909b; }

.main-nav {
    display: flex;
    gap: 35px;
    padding-bottom: 14px;
}

.main-nav a {
    text-decoration: none;
    color: rgba(240, 232, 228, 0.55);
    font-family: 'Jost', sans-serif;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    transition: color 0.3s;
    position: relative;
}

.main-nav a::after {
    content: '';
    position: absolute;
    bottom: -4px; left: 0; right: 0;
    height: 1px;
    background: #c4909b;
    transform: scaleX(0);
    transition: transform 0.3s;
}

.main-nav a:hover { color: #c4909b; }
.main-nav a:hover::after { transform: scaleX(1); }

.panier-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #a36b77;
    color: white;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    font-size: 10px;
    margin-left: 4px;
    font-weight: 500;
}

@media (max-width: 768px) {
    .site-header { padding: 0 20px; }
    .header-top { flex-direction: column; gap: 8px; text-align: center; }
    .main-nav { gap: 15px; flex-wrap: wrap; justify-content: center; }
    .logo-central { font-size: 22px; }
}
</style>

<div class="top-bar">✨ Livraison offerte dès 50€ — Soins naturels made in France</div>

<header class="site-header">

    <div class="header-top">
        <div>LIVRAISON OFFERTE DÈS 50€</div>

        <div style="display: flex; gap: 25px; align-items: center;">
            <?php if (isset($_SESSION['admin_connecte'])): ?>
                <a href="admin.php">ADMIN</a>
                <a href="../php/deconnexion.php">DÉCONNEXION</a>

            <?php elseif (isset($_SESSION['user_nom'])): ?>
                <span style="color: rgba(240,232,228,0.6);">
                    BIENVENUE,
                    <a href="profil.php" style="color: #c4909b; font-weight: 500;">
                        <?php echo htmlspecialchars(strtoupper($_SESSION['user_nom'])); ?>
                    </a> ✨
                </span>
                <a href="../php/deconnexion.php">DÉCONNEXION</a>

            <?php else: ?>
                <a href="connexion.php">CONNEXION</a>
                <a href="inscription.php">INSCRIPTION</a>
            <?php endif; ?>

            <a href="panier.php" style="color: rgba(240,232,228,0.7);">
                PANIER
                <?php if ($nb_articles > 0): ?>
                    <span class="panier-badge"><?php echo $nb_articles; ?></span>
                <?php else: ?>
                    (<?php echo $nb_articles; ?>)
                <?php endif; ?>
            </a>
        </div>
    </div>

    <a href="index.php" class="logo-central">AURA</a>

    <nav class="main-nav">
        <a href="index.php">Accueil</a>
        <a href="boutique.php">Boutique</a>
        <a href="#">Promotions</a>
        <a href="#">Nouveautés</a>
        <a href="contact.php">Contact</a>
    </nav>

</header>