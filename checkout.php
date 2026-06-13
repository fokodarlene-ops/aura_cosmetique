<?php
session_start();
include '../php/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

if (empty($_SESSION['panier'])) {
    header('Location: panier.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$stmt_adr = $pdo->prepare("SELECT * FROM adresses WHERE utilisateur_id = ?");
$stmt_adr->execute([$user_id]);
$adresses = $stmt_adr->fetchAll();

// Calcul total panier
$total = 0;
foreach ($_SESSION['panier'] as $item) {
    $total += $item['prix'] * $item['quantite'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finaliser ma commande | AURA</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    html, body {
        min-height: 100vh;
        font-family: 'Jost', sans-serif;
        background: #0a0608 !important;
        color: #f0e8e4;
    }

    body::before {
        content: '';
        position: fixed;
        top: -200px; left: -200px;
        width: 600px; height: 600px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(163,107,119,0.1), transparent 60%);
        filter: blur(40px);
        pointer-events: none;
        z-index: 0;
    }

    .checkout-main {
        max-width: 1100px;
        margin: 0 auto;
        padding: 50px 30px;
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 40px;
        position: relative;
        z-index: 1;
    }

    /* ─── HEADER PAGE ─── */
    .page-header {
        grid-column: span 2;
        margin-bottom: 10px;
    }

    .page-header .eyebrow {
        font-size: 10px;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: rgba(196,144,155,0.5);
        margin-bottom: 8px;
    }

    .page-header h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 38px;
        font-weight: 300;
        font-style: italic;
        color: #f0e8e4;
    }

    /* ─── STEPS ─── */
    .steps {
        display: flex;
        gap: 0;
        margin-bottom: 35px;
        grid-column: span 2;
    }

    .step {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        position: relative;
    }

    .step:not(:last-child)::after {
        content: '';
        position: absolute;
        right: 0; top: 50%;
        transform: translateY(-50%);
        width: calc(100% - 140px);
        height: 1px;
        background: rgba(163,107,119,0.15);
        left: 140px;
    }

    .step-num {
        width: 32px; height: 32px;
        border-radius: 50%;
        border: 1px solid rgba(163,107,119,0.3);
        display: flex; align-items: center; justify-content: center;
        font-size: 12px;
        color: rgba(240,232,228,0.3);
        flex-shrink: 0;
        transition: all 0.3s;
    }

    .step.active .step-num {
        background: #a36b77;
        border-color: #a36b77;
        color: white;
    }

    .step.done .step-num {
        background: rgba(56,142,60,0.2);
        border-color: rgba(56,142,60,0.4);
        color: #81c784;
    }

    .step-label {
        font-size: 10px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(240,232,228,0.3);
    }

    .step.active .step-label { color: #c4909b; }
    .step.done .step-label { color: rgba(129,199,132,0.7); }

    /* ─── SECTIONS FORMULAIRE ─── */
    .checkout-left { display: flex; flex-direction: column; gap: 20px; }

    .section-card {
        background: rgba(20,8,12,0.7);
        border: 1px solid rgba(163,107,119,0.1);
        border-radius: 16px;
        overflow: hidden;
        transition: border-color 0.3s;
    }

    .section-card:focus-within { border-color: rgba(163,107,119,0.3); }

    .section-head {
        padding: 20px 25px;
        border-bottom: 1px solid rgba(163,107,119,0.08);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-head .num {
        width: 28px; height: 28px;
        background: rgba(163,107,119,0.1);
        border: 1px solid rgba(163,107,119,0.2);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px;
        color: #c4909b;
        flex-shrink: 0;
    }

    .section-head h2 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 18px;
        font-style: italic;
        color: #f0e8e4;
    }

    .section-body { padding: 25px; }

    /* ─── FORMULAIRE INPUTS ─── */
    .form-group { margin-bottom: 18px; }
    .form-group label {
        display: block;
        font-size: 10px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(196,144,155,0.5);
        margin-bottom: 8px;
    }

    .form-input {
        width: 100%;
        padding: 12px 15px;
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(163,107,119,0.18);
        border-radius: 10px;
        color: #f0e8e4;
        font-family: 'Jost', sans-serif;
        font-size: 14px;
        outline: none;
        transition: all 0.3s;
    }
    .form-input:focus { border-color: rgba(196,144,155,0.5); background: rgba(255,255,255,0.05); }
    .form-input::placeholder { color: rgba(240,232,228,0.2); }

    .form-row { display: grid; grid-template-columns: 1fr 2fr; gap: 15px; }

    /* ─── OPTIONS LIVRAISON & PAIEMENT ─── */
    .options-grid { display: flex; flex-direction: column; gap: 12px; }

    .option-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 16px 18px;
        background: rgba(255,255,255,0.02);
        border: 1px solid rgba(163,107,119,0.12);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
    }

    .option-item:hover { border-color: rgba(163,107,119,0.3); background: rgba(163,107,119,0.04); }

    .option-item input[type="radio"] { display: none; }

    .option-item.selected {
        border-color: #a36b77;
        background: rgba(163,107,119,0.08);
    }

    .option-radio {
        width: 18px; height: 18px;
        border-radius: 50%;
        border: 1px solid rgba(163,107,119,0.3);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        transition: all 0.3s;
    }

    .option-item.selected .option-radio {
        border-color: #a36b77;
        background: #a36b77;
    }

    .option-item.selected .option-radio::after {
        content: '';
        width: 6px; height: 6px;
        border-radius: 50%;
        background: white;
    }

    .option-icon { font-size: 20px; }

    .option-info { flex: 1; }
    .option-name { font-size: 13px; color: #f0e8e4; margin-bottom: 3px; }
    .option-desc { font-size: 11px; color: rgba(240,232,228,0.35); }

    .option-price {
        font-family: 'Cormorant Garamond', serif;
        font-size: 16px;
        color: #c4909b;
        font-style: italic;
    }

    /* Champs carte bancaire */
    .card-fields {
        margin-top: 18px;
        padding: 18px;
        background: rgba(163,107,119,0.04);
        border: 1px solid rgba(163,107,119,0.1);
        border-radius: 10px;
        display: none;
    }
    .card-fields.visible { display: block; }

    .card-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    /* ─── RÉCAPITULATIF ─── */
    .checkout-right { }

    .recap-card {
        background: rgba(20,8,12,0.7);
        border: 1px solid rgba(163,107,119,0.1);
        border-radius: 16px;
        padding: 25px;
        position: sticky;
        top: 30px;
    }

    .recap-card h3 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 18px;
        font-style: italic;
        color: #f0e8e4;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(163,107,119,0.08);
    }

    .recap-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid rgba(163,107,119,0.05);
        font-size: 13px;
    }

    .recap-item:last-of-type { border-bottom: none; }

    .recap-item .item-name { color: rgba(240,232,228,0.7); max-width: 200px; }
    .recap-item .item-qty { color: rgba(240,232,228,0.3); font-size: 11px; }
    .recap-item .item-price { color: #f0e8e4; }

    .recap-divider { height: 1px; background: rgba(163,107,119,0.1); margin: 15px 0; }

    .recap-line {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: rgba(240,232,228,0.5);
        margin-bottom: 8px;
    }

    .recap-line.livraison-line { color: rgba(240,232,228,0.4); }
    .recap-line.total {
        color: #f0e8e4;
        font-size: 16px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid rgba(163,107,119,0.1);
    }

    .recap-line.total span:last-child {
        font-family: 'Cormorant Garamond', serif;
        font-size: 22px;
        font-style: italic;
        color: #c4909b;
    }

    .livraison-gratuite {
        color: #81c784;
        font-size: 11px;
    }

    .btn-commander {
        width: 100%;
        padding: 16px;
        background: #a36b77;
        color: white;
        border: none;
        border-radius: 12px;
        font-family: 'Jost', sans-serif;
        font-size: 11px;
        letter-spacing: 3px;
        text-transform: uppercase;
        cursor: pointer;
        margin-top: 20px;
        transition: all 0.3s;
        box-shadow: 0 6px 20px rgba(163,107,119,0.3);
    }
    .btn-commander:hover { background: #8a5a66; transform: translateY(-2px); box-shadow: 0 10px 28px rgba(163,107,119,0.4); }

    .secure-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: 12px;
        font-size: 11px;
        color: rgba(240,232,228,0.25);
    }

    .btn-retour {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: rgba(240,232,228,0.3);
        text-decoration: none;
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-top: 15px;
        transition: color 0.3s;
    }
    .btn-retour:hover { color: #c4909b; }

    @media (max-width: 900px) {
        .checkout-main { grid-template-columns: 1fr; }
        .page-header { grid-column: span 1; }
        .steps { grid-column: span 1; overflow-x: auto; }
        .recap-card { position: static; }
    }
    </style>
</head>
<body>

<?php include '../php/views/templates/header.php'; ?>

<form action="../php/valider_commande.php" method="POST" id="checkoutForm">
<div class="checkout-main">

    <!-- En-tête -->
    <div class="page-header">
        <div class="eyebrow">Commande</div>
        <h1>Finaliser ma commande</h1>
    </div>

    <!-- Étapes -->
    <div class="steps">
        <div class="step done">
            <div class="step-num">✓</div>
            <div class="step-label">Panier</div>
        </div>
        <div class="step active">
            <div class="step-num">2</div>
            <div class="step-label">Livraison</div>
        </div>
        <div class="step active">
            <div class="step-num">3</div>
            <div class="step-label">Paiement</div>
        </div>
        <div class="step">
            <div class="step-num">4</div>
            <div class="step-label">Confirmation</div>
        </div>
    </div>

    <!-- GAUCHE : Formulaires -->
    <div class="checkout-left">

        <!-- 1. Adresse de livraison -->
        <div class="section-card">
            <div class="section-head">
                <div class="num">1</div>
                <h2>Adresse de livraison</h2>
            </div>
            <div class="section-body">
                <?php if (!empty($adresses)): ?>
                <div class="options-grid" style="margin-bottom:20px;">
                    <?php foreach ($adresses as $i => $adr): ?>
                    <label class="option-item <?php echo $i === 0 ? 'selected' : ''; ?>"
                           onclick="selectOption(this, 'adresse')">
                        <input type="radio" name="adresse_id" value="<?php echo $adr['id']; ?>"
                               <?php echo $i === 0 ? 'checked' : ''; ?>>
                        <div class="option-radio"></div>
                        <div class="option-icon">📍</div>
                        <div class="option-info">
                            <div class="option-name"><?php echo htmlspecialchars($adr['rue']); ?></div>
                            <div class="option-desc"><?php echo htmlspecialchars($adr['code_postal'].' '.$adr['ville']); ?></div>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
                <p style="font-size:11px;color:rgba(240,232,228,0.3);margin-bottom:15px;">Ou entrez une nouvelle adresse :</p>
                <?php endif; ?>

                <div class="form-group">
                    <label>Rue et numéro</label>
                    <input type="text" name="rue" class="form-input"
                           placeholder="Ex : 12 rue des Lilas"
                           value="<?php echo !empty($adresses) ? htmlspecialchars($adresses[0]['rue']) : ''; ?>">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Code Postal</label>
                        <input type="text" name="code_postal" class="form-input"
                               placeholder="75001"
                               value="<?php echo !empty($adresses) ? htmlspecialchars($adresses[0]['code_postal']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="ville" class="form-input"
                               placeholder="Paris"
                               value="<?php echo !empty($adresses) ? htmlspecialchars($adresses[0]['ville']) : ''; ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Mode de livraison -->
        <div class="section-card">
            <div class="section-head">
                <div class="num">2</div>
                <h2>Mode de livraison</h2>
            </div>
            <div class="section-body">
                <div class="options-grid">
                    <label class="option-item selected" onclick="selectOption(this, 'livraison'); setLivraison(0)">
                        <input type="radio" name="livraison" value="standard" checked>
                        <div class="option-radio"></div>
                        <div class="option-icon">🚚</div>
                        <div class="option-info">
                            <div class="option-name">Livraison standard</div>
                            <div class="option-desc">3 à 5 jours ouvrés</div>
                        </div>
                        <div class="option-price">
                            <?php echo $total >= 50 ? '<span class="livraison-gratuite">Gratuite</span>' : '4,90 €'; ?>
                        </div>
                    </label>
                    <label class="option-item" onclick="selectOption(this, 'livraison'); setLivraison(9.90)">
                        <input type="radio" name="livraison" value="express">
                        <div class="option-radio"></div>
                        <div class="option-icon">⚡</div>
                        <div class="option-info">
                            <div class="option-name">Livraison express</div>
                            <div class="option-desc">Livraison sous 24h</div>
                        </div>
                        <div class="option-price">9,90 €</div>
                    </label>
                    <label class="option-item" onclick="selectOption(this, 'livraison'); setLivraison(0)">
                        <input type="radio" name="livraison" value="click_collect">
                        <div class="option-radio"></div>
                        <div class="option-icon">🏪</div>
                        <div class="option-info">
                            <div class="option-name">Click & Collect</div>
                            <div class="option-desc">Retrait en boutique sous 2h</div>
                        </div>
                        <div class="option-price livraison-gratuite">Gratuit</div>
                    </label>
                </div>
            </div>
        </div>

        <!-- 3. Mode de paiement -->
        <div class="section-card">
            <div class="section-head">
                <div class="num">3</div>
                <h2>Mode de paiement</h2>
            </div>
            <div class="section-body">
                <div class="options-grid">
                    <label class="option-item selected" onclick="selectOption(this, 'paiement'); showCardFields(true)">
                        <input type="radio" name="paiement" value="carte" checked>
                        <div class="option-radio"></div>
                        <div class="option-icon">💳</div>
                        <div class="option-info">
                            <div class="option-name">Carte bancaire</div>
                            <div class="option-desc">Visa, Mastercard, CB</div>
                        </div>
                    </label>
                    <label class="option-item" onclick="selectOption(this, 'paiement'); showCardFields(false)">
                        <input type="radio" name="paiement" value="paypal">
                        <div class="option-radio"></div>
                        <div class="option-icon">🅿️</div>
                        <div class="option-info">
                            <div class="option-name">PayPal</div>
                            <div class="option-desc">Paiement sécurisé via PayPal</div>
                        </div>
                    </label>
                    <label class="option-item" onclick="selectOption(this, 'paiement'); showCardFields(false)">
                        <input type="radio" name="paiement" value="apple_pay">
                        <div class="option-radio"></div>
                        <div class="option-icon">🍎</div>
                        <div class="option-info">
                            <div class="option-name">Apple Pay</div>
                            <div class="option-desc">Paiement rapide et sécurisé</div>
                        </div>
                    </label>
                </div>

                <!-- Champs carte -->
                <div class="card-fields visible" id="cardFields">
                    <div class="form-group">
                        <label>Numéro de carte</label>
                        <input type="text" class="form-input" placeholder="1234 5678 9012 3456" maxlength="19" id="cardNum">
                    </div>
                    <div class="card-row">
                        <div class="form-group">
                            <label>Date d'expiration</label>
                            <input type="text" class="form-input" placeholder="MM/AA" maxlength="5">
                        </div>
                        <div class="form-group">
                            <label>CVV</label>
                            <input type="text" class="form-input" placeholder="123" maxlength="3">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nom sur la carte</label>
                        <input type="text" class="form-input" placeholder="DUPONT Marie">
                    </div>
                </div>
            </div>
        </div>

        <a href="panier.php" class="btn-retour">← Retour au panier</a>

    </div>

    <!-- DROITE : Récapitulatif -->
    <div class="checkout-right">
        <div class="recap-card">
            <h3>Récapitulatif</h3>

            <?php foreach ($_SESSION['panier'] as $item): ?>
            <div class="recap-item">
                <div>
                    <div class="item-name"><?php echo htmlspecialchars($item['nom']); ?></div>
                    <div class="item-qty">× <?php echo $item['quantite']; ?></div>
                </div>
                <div class="item-price"><?php echo number_format($item['prix'] * $item['quantite'], 2, ',', ' '); ?> €</div>
            </div>
            <?php endforeach; ?>

            <div class="recap-divider"></div>

            <div class="recap-line">
                <span>Sous-total</span>
                <span><?php echo number_format($total, 2, ',', ' '); ?> €</span>
            </div>
            <div class="recap-line livraison-line">
                <span>Livraison</span>
                <span id="livraisonAffichage">
                    <?php echo $total >= 50 ? '<span class="livraison-gratuite">Gratuite</span>' : '4,90 €'; ?>
                </span>
            </div>
            <div class="recap-line total">
                <span>Total</span>
                <span id="totalAffichage"><?php echo number_format($total + ($total < 50 ? 4.90 : 0), 2, ',', ' '); ?> €</span>
            </div>

            <button type="submit" class="btn-commander">
                Confirmer la commande →
            </button>

            <div class="secure-note">
                🔒 Paiement 100% sécurisé
            </div>
        </div>
    </div>

</div>
</form>

<?php include '../php/views/templates/footer.php'; ?>

<script>
const totalBase = <?php echo $total; ?>;

function selectOption(el, group) {
    document.querySelectorAll(`input[name="${group}"] ~ *`).forEach(() => {});
    const parent = el.closest('.options-grid');
    parent.querySelectorAll('.option-item').forEach(i => i.classList.remove('selected'));
    el.classList.add('selected');
    el.querySelector('input[type="radio"]').checked = true;
}

function setLivraison(frais) {
    const livraisonEl = document.getElementById('livraisonAffichage');
    const totalEl = document.getElementById('totalAffichage');

    if (frais === 0) {
        livraisonEl.innerHTML = totalBase >= 50 || frais === 0
            ? '<span class="livraison-gratuite">Gratuite</span>'
            : '4,90 €';
    } else {
        livraisonEl.textContent = frais.toFixed(2).replace('.', ',') + ' €';
    }

    const newTotal = totalBase + frais;
    totalEl.textContent = newTotal.toFixed(2).replace('.', ',') + ' €';
}

function showCardFields(show) {
    const fields = document.getElementById('cardFields');
    if (show) fields.classList.add('visible');
    else fields.classList.remove('visible');
}

// Format numéro carte
document.getElementById('cardNum').addEventListener('input', function() {
    let val = this.value.replace(/\D/g, '').substring(0, 16);
    this.value = val.replace(/(.{4})/g, '$1 ').trim();
});
</script>

</body>
</html>