<?php
error_reporting(0);
ini_set('display_errors', 0);
session_start();
include '../php/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$produit = null;

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([$id]);
    $produit = $stmt->fetch();
}

if (!$produit) {
    include '../php/views/templates/header.php';
    echo "<p style='text-align:center; padding: 80px; color: #c4909b; font-family:Jost,sans-serif;'>Produit introuvable.</p>";
    include '../php/views/templates/footer.php';
    exit;
}

$image_url = 'http://localhost/aura_cosmetique/image/' . htmlspecialchars($produit['image']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($produit['nom']); ?> | AURA</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Jost', sans-serif;
        background: #0a0608 !important;
        color: #f0e8e4;
        min-height: 100vh;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 30px 8%;
        color: rgba(196,144,155,0.6);
        text-decoration: none;
        font-size: 11px;
        letter-spacing: 2px;
        text-transform: uppercase;
        transition: color 0.3s;
    }
    .back-link:hover { color: #c4909b; }

    .product-page {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        padding: 20px 8% 80px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .product-image-box {
        position: relative;
    }

    .product-image-box img {
        width: 100%;
        height: 580px;
        object-fit: cover;
        border-radius: 16px;
        display: block;
    }

    .product-image-box::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 16px;
        background: linear-gradient(to bottom, transparent 50%, rgba(10,6,8,0.4) 100%);
        pointer-events: none;
    }

    .product-badge {
        position: absolute;
        top: 20px; left: 20px;
        background: rgba(163,107,119,0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(163,107,119,0.3);
        color: #c4909b;
        font-size: 9px;
        letter-spacing: 3px;
        text-transform: uppercase;
        padding: 6px 14px;
        border-radius: 20px;
        z-index: 2;
    }

    .product-info {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 20px 0;
    }

    .product-category {
        font-size: 10px;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: rgba(196,144,155,0.5);
        margin-bottom: 15px;
    }

    .product-info h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 48px;
        font-weight: 300;
        font-style: italic;
        color: #f0e8e4;
        line-height: 1.1;
        margin-bottom: 20px;
    }

    .product-price {
        font-family: 'Cormorant Garamond', serif;
        font-size: 32px;
        font-style: italic;
        color: #c4909b;
        margin-bottom: 30px;
    }

    .divider {
        height: 1px;
        background: rgba(163,107,119,0.1);
        margin: 25px 0;
    }

    .product-description {
        font-size: 14px;
        line-height: 1.9;
        color: rgba(240,232,228,0.55);
        margin-bottom: 25px;
    }

    .product-conseil {
        background: rgba(163,107,119,0.05);
        border: 1px solid rgba(163,107,119,0.1);
        border-radius: 12px;
        padding: 18px 20px;
        margin-bottom: 30px;
    }

    .product-conseil h4 {
        font-size: 9px;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: #c4909b;
        margin-bottom: 8px;
    }

    .product-conseil p {
        font-size: 13px;
        color: rgba(240,232,228,0.4);
        line-height: 1.7;
    }

    .form-panier {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .qty-input {
        width: 70px;
        padding: 14px 12px;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(163,107,119,0.2);
        border-radius: 10px;
        color: #f0e8e4;
        font-family: 'Jost', sans-serif;
        font-size: 15px;
        text-align: center;
        outline: none;
        transition: border-color 0.3s;
    }

    .btn-panier {
        flex: 1;
        padding: 15px;
        background: #a36b77;
        color: white;
        border: none;
        border-radius: 10px;
        font-family: 'Jost', sans-serif;
        font-size: 11px;
        letter-spacing: 3px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 6px 20px rgba(163,107,119,0.3);
    }
    .btn-panier:hover {
        background: #8a5a66;
        transform: translateY(-2px);
    }

    @media (max-width: 900px) {
        .product-page { grid-template-columns: 1fr; gap: 30px; padding: 20px 5% 60px; }
        .product-image-box img { height: 350px; }
        .product-info h1 { font-size: 36px; }
        .back-link { margin: 20px 5%; }
    }
    </style>
</head>
<body>

<?php include '../php/views/templates/header.php'; ?>

<a href="boutique.php" class="back-link">← Retour à la boutique</a>

<div class="product-page">

    <div class="product-image-box">
        <div class="product-badge">Collection AURA</div>
        <img src="<?php echo $image_url; ?>"
             alt="<?php echo htmlspecialchars($produit['nom']); ?>">
    </div>

    <div class="product-info">
        <div class="product-category">Soin Visage — AURA Cosmétique</div>

        <h1><?php echo htmlspecialchars($produit['nom']); ?></h1>

        <div class="product-price"><?php echo number_format($produit['prix'], 2, ',', ' '); ?> €</div>

        <div class="divider"></div>

        <p class="product-description">
            <?php
            if (!empty($produit['description'])) {
                echo htmlspecialchars($produit['description']);
            } else {
                echo "Découvrez ce soin exclusif AURA, conçu pour révéler et sublimer votre peau au quotidien. Une formule bioactive qui agit en profondeur pour vous offrir un éclat naturel incomparable. ✨";
            }
            ?>
        </p>

        <div class="product-conseil">
            <h4>Conseils d'utilisation</h4>
            <p>Appliquez ce soin sur une peau propre et sèche, matin et soir, en effectuant de légères pressions circulaires pour favoriser l'absorption.</p>
        </div>

        <form action="../php/ajoutpanier.php" method="POST" class="form-panier">
            <input type="hidden" name="produit_nom" value="<?php echo htmlspecialchars($produit['nom']); ?>">
            <input type="hidden" name="produit_prix" value="<?php echo $produit['prix']; ?>">
            <input type="hidden" name="id" value="<?php echo (int)$produit['id']; ?>">
            <input type="number" name="quantite" value="1" min="1" max="99" class="qty-input">
            <button type="submit" class="btn-panier">Ajouter au panier</button>
        </form>
    </div>
</div>

<?php include '../php/views/templates/footer.php'; ?>

</body>
</html>