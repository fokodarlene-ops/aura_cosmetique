<?php
session_start();
include '../php/db.php';
include '../php/views/templates/header.php';

// Récupération de tous les produits
$req = $pdo->query("SELECT * FROM produits ORDER BY id DESC");
$produits = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique | AURA Cosmétique</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
    :root {
        --rose:   #a36b77;
        --doux:   #c4909b;
        --creme:  #1a0e0a;
        --brun:   #2c1810;
        --gris:   #231208;
        --texte:  #f0e8e4;
    }

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Jost', sans-serif;
        background: var(--creme);
        color: var(--texte);
        overflow-x: hidden;
    }

    /* ─── HERO BOUTIQUE ─── */
    .boutique-hero {
        background: var(--brun);
        padding: 80px 60px 60px;
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid rgba(163,107,119,0.15);
    }

    .boutique-hero::before {
        content: 'COLLECTION';
        position: absolute;
        right: -20px; top: -20px;
        font-family: 'Cormorant Garamond', serif;
        font-size: 160px;
        color: rgba(163,107,119,0.05);
        letter-spacing: 5px;
        line-height: 1;
        font-style: italic;
        user-select: none;
    }

    .boutique-hero .eyebrow {
        font-size: 10px;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--doux);
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .boutique-hero .eyebrow::before {
        content: '';
        display: block;
        width: 30px; height: 1px;
        background: var(--doux);
    }

    .boutique-hero h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 64px;
        font-weight: 300;
        font-style: italic;
        color: var(--texte);
        line-height: 1.1;
        margin-bottom: 15px;
    }

    .boutique-hero p {
        font-size: 13px;
        color: rgba(240,232,228,0.45);
        letter-spacing: 1px;
        max-width: 400px;
    }

    /* ─── BARRE FILTRES ─── */
    .filter-bar {
        background: var(--gris);
        padding: 20px 60px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(163,107,119,0.1);
        position: sticky;
        top: 70px;
        z-index: 50;
    }

    .filter-left {
        display: flex;
        gap: 5px;
    }

    .filter-btn {
        padding: 7px 18px;
        background: transparent;
        border: 1px solid rgba(163,107,119,0.25);
        color: rgba(240,232,228,0.5);
        font-family: 'Jost', sans-serif;
        font-size: 11px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        cursor: pointer;
        border-radius: 25px;
        transition: all 0.3s;
    }
    .filter-btn:hover,
    .filter-btn.active {
        background: var(--rose);
        border-color: var(--rose);
        color: white;
    }

    .filter-count {
        font-size: 11px;
        color: rgba(240,232,228,0.3);
        letter-spacing: 1px;
    }

    /* ─── GRILLE PRODUITS ─── */
    .boutique-main {
        padding: 60px;
        background: var(--creme);
    }

    .produits-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .produit-card {
        cursor: pointer;
        transition: transform 0.4s;
    }
    .produit-card:hover { transform: translateY(-6px); }

    .produit-card-img {
        position: relative;
        height: 360px;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .produit-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        inset: 0;
        border-radius: 15px;
        transition: transform 0.5s ease;
    }

    .produit-card:hover .produit-card-img img {
        transform: scale(1.04);
    }

    .img-text {
        font-family: 'Cormorant Garamond', serif;
        font-style: italic;
        color: rgba(255,255,255,0.5);
        font-size: 15px;
        position: relative;
        z-index: 1;
    }

    .badge-best {
        position: absolute;
        top: 14px; left: 14px;
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(8px);
        color: var(--doux);
        font-size: 9px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 500;
        border: 1px solid rgba(196,144,155,0.3);
        z-index: 2;
    }

    .card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(26,14,10,0.6), transparent 50%);
        border-radius: 15px;
        opacity: 0;
        transition: opacity 0.3s;
        z-index: 2;
        display: flex;
        align-items: flex-end;
        padding: 20px;
    }

    .produit-card:hover .card-overlay { opacity: 1; }

    .btn-voir {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 22px;
        background: rgba(255,255,255,0.9);
        color: var(--brun);
        font-family: 'Jost', sans-serif;
        font-size: 11px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        border-radius: 25px;
        text-decoration: none;
        transition: all 0.3s;
    }
    .btn-voir:hover { background: var(--doux); color: white; }

    .btn-add-float {
        position: absolute;
        bottom: 14px; right: 14px;
        width: 40px; height: 40px;
        background: var(--rose);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
        box-shadow: 0 4px 15px rgba(163,107,119,0.4);
        opacity: 0;
        transition: opacity 0.3s, transform 0.3s;
        cursor: pointer;
        border: none;
        z-index: 3;
    }

    .produit-card:hover .btn-add-float {
        opacity: 1;
        transform: scale(1.1);
    }

    .produit-cat {
        font-size: 10px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(163,107,119,0.6);
        margin-bottom: 6px;
    }

    .produit-nom {
        font-family: 'Cormorant Garamond', serif;
        font-size: 21px;
        color: var(--texte);
        font-style: italic;
        margin-bottom: 10px;
        line-height: 1.2;
    }

    .produit-prix {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .prix-actuel {
        font-size: 15px;
        color: var(--doux);
        font-weight: 500;
    }

    .prix-barre {
        font-size: 12px;
        color: rgba(163,107,119,0.35);
        text-decoration: line-through;
    }

    /* ─── MESSAGE VIDE ─── */
    .empty-boutique {
        grid-column: span 3;
        text-align: center;
        padding: 80px 20px;
    }

    .empty-boutique .icon {
        font-size: 3rem;
        display: block;
        margin-bottom: 20px;
    }

    .empty-boutique p {
        font-family: 'Cormorant Garamond', serif;
        font-style: italic;
        font-size: 1.3rem;
        color: rgba(240,232,228,0.3);
    }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 1024px) {
        .produits-grid { grid-template-columns: repeat(2, 1fr); }
        .empty-boutique { grid-column: span 2; }
    }

    @media (max-width: 640px) {
        .boutique-hero { padding: 50px 20px 40px; }
        .boutique-hero h1 { font-size: 40px; }
        .boutique-main { padding: 30px 20px; }
        .produits-grid { grid-template-columns: 1fr; }
        .filter-bar { padding: 15px 20px; flex-wrap: wrap; gap: 10px; }
        .empty-boutique { grid-column: span 1; }
    }
    </style>
</head>
<body>

<!-- HERO BOUTIQUE -->
<section class="boutique-hero">
    <div class="eyebrow">Aura Cosmétique</div>
    <h1>Notre Collection</h1>
    <p>Des soins formulés avec précision pour sublimer votre peau au quotidien.</p>
</section>

<!-- BARRE FILTRES -->
<div class="filter-bar">
    <div class="filter-left">
        <button class="filter-btn active">Tout</button>
        <button class="filter-btn">Soins visage</button>
        <button class="filter-btn">Soins lèvres</button>
        <button class="filter-btn">Huiles</button>
    </div>
    <span class="filter-count"><?php echo count($produits); ?> produit<?php echo count($produits) > 1 ? 's' : ''; ?></span>
</div>

<!-- GRILLE PRODUITS -->
<section class="boutique-main">
    <div class="produits-grid">

        <?php if (empty($produits)): ?>
            <div class="empty-boutique">
                <span class="icon">🌸</span>
                <p>La collection arrive bientôt...</p>
            </div>

        <?php else: ?>
            <?php
            $gradients = [
                'linear-gradient(145deg,#3a1a20,#c4909b)',
                'linear-gradient(145deg,#1a2030,#8090b8)',
                'linear-gradient(145deg,#1a2a18,#708868)',
                'linear-gradient(145deg,#2a1a10,#c8a870)',
                'linear-gradient(145deg,#2a1020,#a87090)',
                'linear-gradient(145deg,#101a2a,#7090a8)',
            ];
            $i = 0;
            foreach ($produits as $p):
                $gradient = $gradients[$i % count($gradients)];
                $i++;
            ?>
            <div class="produit-card">
                <div class="produit-card-img" style="background: <?php echo $gradient; ?>;">

                    <?php if ($i <= 2): ?>
                        <span class="badge-best">Best-Seller</span>
                    <?php endif; ?>

                    <?php if (!empty($p['image'])): ?>
                        <img src="../image/<?php echo htmlspecialchars($p['image']); ?>"
                             alt="<?php echo htmlspecialchars($p['nom']); ?>">
                    <?php else: ?>
                        <span class="img-text"><?php echo htmlspecialchars($p['nom']); ?></span>
                    <?php endif; ?>

                    <!-- Overlay au survol -->
                    <div class="card-overlay">
                        <a href="produit_details.php?id=<?php echo (int)$p['id']; ?>" class="btn-voir">
                            Voir le produit →
                        </a>
                    </div>

                    <!-- Bouton ajout panier -->
                    <form action="../php/ajoutpanier.php" method="POST">
                        <input type="hidden" name="produit_nom" value="<?php echo htmlspecialchars($p['nom']); ?>">
                        <input type="hidden" name="produit_prix" value="<?php echo $p['prix']; ?>">
                        <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                        <input type="hidden" name="quantite" value="1">
                        <button type="submit" class="btn-add-float" title="Ajouter au panier">+</button>
                    </form>

                </div>

                <a href="produit_details.php?id=<?php echo (int)$p['id']; ?>" style="text-decoration:none;">
                    <div class="produit-cat">Soin Aura</div>
                    <div class="produit-nom"><?php echo htmlspecialchars($p['nom']); ?></div>
                    <div class="produit-prix">
                        <span class="prix-actuel"><?php echo number_format($p['prix'], 2, ',', ' '); ?> €</span>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</section>

<?php include '../php/views/templates/footer.php'; ?>

</body>
</html>