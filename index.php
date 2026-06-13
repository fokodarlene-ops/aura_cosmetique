<?php
session_start();
include '../php/db.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AURA Cosmétique | L'éclat comme rituel</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
<style>
:root {
  --rose:    #a36b77;
  --rose-lt: #d4a0aa;
  --creme:   #1a0e0a;
  --brun:    #2c1810;
  --gris:    #231208;
  --texte:   #f0e8e4;
  --doux:    #c4909b;
  --card-bg: #2c1810;
  --border:  rgba(163,107,119,0.2);
}

*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

html { scroll-behavior: smooth; }

body {
  font-family: 'Jost', sans-serif;
  background: var(--creme);
  color: var(--texte);
  overflow-x: hidden;
}

/* ─── BARRE TOP ─── */
.top-bar {
  background: var(--rose);
  color: white;
  text-align: center;
  padding: 10px;
  font-size: 11px;
  letter-spacing: 3px;
  text-transform: uppercase;
}

/* ─── HEADER ─── */
.site-header {
  position: sticky;
  top: 0;
  z-index: 100;
  background: rgba(26, 14, 10, 0.95);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid rgba(163,107,119,0.15);
  padding: 0 60px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 70px;
}

.header-logo {
  font-family: 'Cormorant Garamond', serif;
  font-size: 22px;
  letter-spacing: 5px;
  text-transform: uppercase;
  color: #f0e8e4;
  text-decoration: none;
}

.header-nav {
  display: flex;
  gap: 35px;
}

.header-nav a {
  font-size: 11px;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: rgba(240,232,228,0.6);
  text-decoration: none;
  transition: color 0.3s;
}
.header-nav a:hover { color: var(--doux); }

.header-icons {
  display: flex;
  gap: 20px;
  align-items: center;
}

.header-icons a {
  font-size: 11px;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: rgba(240,232,228,0.6);
  text-decoration: none;
  transition: color 0.3s;
}
.header-icons a:hover { color: var(--doux); }

.panier-link {
  background: var(--rose);
  color: white !important;
  padding: 8px 18px;
  border-radius: 25px;
  font-size: 11px !important;
}

/* ─── HERO ─── */
.hero {
  position: relative;
  height: 95vh;
  background: linear-gradient(160deg, rgba(44,24,16,0.85) 0%, rgba(26,14,10,0.7) 60%, rgba(14,8,6,0.5) 100%), url('../image/ser.jpg') no-repeat center center / cover;
  overflow: hidden;
  display: flex;
  align-items: flex-end;
  padding: 0 0 80px 80px;
}

.hero-bg-text {
  position: absolute;
  top: -30px; right: -20px;
  font-family: 'Cormorant Garamond', serif;
  font-size: 280px;
  color: rgba(163,107,119,0.06);
  letter-spacing: -10px;
  line-height: 1;
  user-select: none;
  font-style: italic;
}

.hero-circle {
  position: absolute;
  top: -80px; right: -80px;
  width: 650px; height: 650px;
  border-radius: 50%;
  background: radial-gradient(circle at 40% 40%, rgba(212,160,170,0.35), rgba(163,107,119,0.18));
}

.hero-circle2 {
  position: absolute;
  bottom: -120px; left: 40%;
  width: 400px; height: 400px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255,255,255,0.3), transparent 70%);
}

.hero-content {
  position: relative;
  z-index: 2;
  max-width: 680px;
}

.hero-eyebrow {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 10px;
  letter-spacing: 4px;
  text-transform: uppercase;
  color: var(--rose);
  margin-bottom: 28px;
}
.hero-eyebrow::before { content: ''; display: block; width: 35px; height: 1px; background: var(--rose); }

.hero-content h1 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 88px;
  font-weight: 300;
  line-height: 1.0;
  color: #f0e8e4;
  margin-bottom: 28px;
}

.hero-content h1 em {
  font-style: italic;
  color: var(--doux);
}

.hero-content p {
  font-size: 14px;
  color: rgba(240,232,228,0.55);
  line-height: 1.9;
  letter-spacing: 0.5px;
  margin-bottom: 45px;
  max-width: 420px;
}

.hero-cta {
  display: flex;
  align-items: center;
  gap: 30px;
}

.btn-hero {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: 11px;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: rgba(240,232,228,0.7);
  text-decoration: none;
  border-bottom: 1px solid rgba(240,232,228,0.3);
  padding-bottom: 5px;
  transition: all 0.3s;
}
.btn-hero:hover { color: var(--doux); border-color: var(--doux); }

.btn-hero-filled {
  padding: 14px 35px;
  background: var(--rose);
  color: white;
  text-decoration: none;
  font-size: 11px;
  letter-spacing: 3px;
  text-transform: uppercase;
  border-radius: 30px;
  transition: all 0.3s;
  box-shadow: 0 8px 30px rgba(163,107,119,0.35);
}
.btn-hero-filled:hover { background: #8a5a66; transform: translateY(-2px); }

.hero-product-float {
  position: absolute;
  right: 120px;
  top: 50%;
  transform: translateY(-50%);
  text-align: center;
}

.hero-product-float .prod-img {
  width: 300px; height: 420px;
  background: linear-gradient(160deg, #e8c4cc 0%, #c4909b 50%, #8c5a66 100%);
  border-radius: 150px 150px 150px 30px;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 40px 40px 80px rgba(163,107,119,0.25);
  position: relative;
}

.hero-product-float .prod-img span {
  font-family: 'Cormorant Garamond', serif;
  font-style: italic;
  color: rgba(255,255,255,0.7);
  font-size: 15px;
}

.hero-badge {
  position: absolute;
  bottom: -20px; left: -40px;
  background: white;
  padding: 14px 20px;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
  text-align: left;
  min-width: 160px;
}
.hero-badge .hb-label {
  font-size: 9px;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: #bbb;
  margin-bottom: 5px;
}
.hero-badge .hb-val {
  font-family: 'Cormorant Garamond', serif;
  font-size: 18px;
  color: var(--rose);
  font-style: italic;
}
.hero-badge .hb-price {
  font-size: 11px;
  color: #888;
  margin-top: 2px;
}

/* ─── SECTION PRODUITS ─── */
.section-produits {
  padding: 100px 60px;
  background: #1a0e0a;
}

.section-head {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 50px;
}

.section-head .left .eyebrow {
  font-size: 10px;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--doux);
  margin-bottom: 12px;
}

.section-head h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 46px;
  font-weight: 300;
  color: #f0e8e4;
  font-style: italic;
}

.section-head a {
  font-size: 11px;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--doux);
  text-decoration: none;
  border-bottom: 1px solid var(--doux);
  padding-bottom: 3px;
  transition: opacity 0.3s;
}
.section-head a:hover { opacity: 0.7; }

.produits-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
}

.produit-card {
  cursor: pointer;
  transition: transform 0.4s;
}
.produit-card:hover { transform: translateY(-6px); }

.produit-card-img {
  position: relative;
  height: 320px;
  border-radius: 15px;
  overflow: hidden;
  margin-bottom: 16px;
  background: linear-gradient(145deg, #f0dde0, #d4a0aa);
  display: flex;
  align-items: center;
  justify-content: center;
}

.produit-card-img:nth-child(1) { background: linear-gradient(145deg, #ecdad8, #c4909b); }

.produit-card-img .img-text {
  font-family: 'Cormorant Garamond', serif;
  font-style: italic;
  color: rgba(255,255,255,0.6);
  font-size: 14px;
}

.badge-best {
  position: absolute;
  top: 14px; left: 14px;
  background: rgba(255,255,255,0.9);
  color: var(--rose);
  font-size: 9px;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  padding: 5px 12px;
  border-radius: 20px;
  font-weight: 500;
}

.btn-add-float {
  position: absolute;
  bottom: 14px; right: 14px;
  width: 38px; height: 38px;
  background: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  color: var(--rose);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  opacity: 0;
  transition: opacity 0.3s;
  cursor: pointer;
  border: none;
}

.produit-card:hover .btn-add-float { opacity: 1; }

.produit-cat {
  font-size: 10px;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: rgba(163,107,119,0.6);
  margin-bottom: 5px;
}

.produit-nom {
  font-family: 'Cormorant Garamond', serif;
  font-size: 19px;
  color: #f0e8e4;
  font-style: italic;
  margin-bottom: 8px;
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
  color: rgba(163,107,119,0.4);
  text-decoration: line-through;
}

.prix-vol {
  font-size: 11px;
  color: rgba(240,232,228,0.3);
}

/* ─── SECTION PHILOSOPHIE ─── */
.section-philo {
  padding: 100px 60px;
  background: #231208;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 80px;
  align-items: center;
}

.philo-img {
  height: 520px;
  border-radius: 20px;
  background: linear-gradient(145deg, #e0c8cc, #c09098);
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
}

.philo-img::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(44,24,16,0.3), transparent);
}

.philo-img span {
  font-family: 'Cormorant Garamond', serif;
  font-style: italic;
  color: rgba(255,255,255,0.6);
  font-size: 16px;
  position: relative;
  z-index: 1;
}

.philo-content .eyebrow {
  font-size: 10px;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--doux);
  margin-bottom: 20px;
}

.philo-content h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 48px;
  font-weight: 300;
  line-height: 1.15;
  color: #f0e8e4;
  margin-bottom: 25px;
}
.philo-content h2 em { font-style: italic; color: var(--doux); }

.philo-content p {
  font-size: 14px;
  color: rgba(240,232,228,0.5);
  line-height: 1.9;
  margin-bottom: 35px;
}

.btn-philo {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: 11px;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: rgba(240,232,228,0.7);
  text-decoration: none;
  border-bottom: 1px solid rgba(240,232,228,0.3);
  padding-bottom: 5px;
  transition: all 0.3s;
}
.btn-philo:hover { color: var(--doux); border-color: var(--doux); }

/* ─── SECTION 4 ÉTAPES ─── */
.section-etapes {
  padding: 100px 60px;
  background: #1a0e0a;
  text-align: center;
}

.etapes-eyebrow {
  font-size: 10px;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--doux);
  margin-bottom: 15px;
}

.section-etapes h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 50px;
  font-weight: 300;
  color: #f0e8e4;
  margin-bottom: 70px;
}

.etapes-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 0;
}

.etape {
  padding: 0 40px;
  border-right: 1px solid rgba(163,107,119,0.15);
  text-align: left;
}
.etape:last-child { border-right: none; }

.etape-num {
  font-family: 'Cormorant Garamond', serif;
  font-size: 60px;
  color: rgba(163,107,119,0.15);
  line-height: 1;
  margin-bottom: 20px;
}

.etape h3 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 22px;
  font-style: italic;
  color: #f0e8e4;
  margin-bottom: 12px;
}

.etape p {
  font-size: 13px;
  color: rgba(240,232,228,0.4);
  line-height: 1.7;
}

/* ─── SECTION QUIZ ─── */
.section-quiz {
  padding: 120px 60px;
  background: #231208;
  text-align: center;
}

.quiz-eyebrow {
  font-size: 10px;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--doux);
  margin-bottom: 20px;
}

.section-quiz h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 56px;
  font-weight: 300;
  color: #f0e8e4;
  margin-bottom: 15px;
}

.section-quiz p {
  font-size: 14px;
  color: rgba(240,232,228,0.5);
  max-width: 480px;
  margin: 0 auto 40px;
  line-height: 1.8;
}

.quiz-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(163,107,119,0.12);
  color: var(--doux);
  font-size: 12px;
  letter-spacing: 1px;
  padding: 8px 20px;
  border-radius: 20px;
  margin-bottom: 25px;
  border: 1px solid rgba(163,107,119,0.2);
}

.btn-quiz {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  padding: 16px 45px;
  background: var(--brun);
  color: white;
  text-decoration: none;
  font-size: 11px;
  letter-spacing: 3px;
  text-transform: uppercase;
  border-radius: 35px;
  transition: all 0.3s;
}
.btn-quiz:hover { background: var(--rose); transform: translateY(-2px); }

/* ─── SECTION NEWSLETTER ─── */
.section-newsletter {
  padding: 100px 60px;
  background: var(--brun);
  text-align: center;
  position: relative;
  overflow: hidden;
}

.section-newsletter::before {
  content: '';
  position: absolute;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  width: 600px; height: 600px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(163,107,119,0.15), transparent 70%);
}

.newsletter-eyebrow {
  font-size: 10px;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--doux);
  margin-bottom: 20px;
  position: relative;
}

.section-newsletter h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 52px;
  font-weight: 300;
  color: white;
  margin-bottom: 15px;
  position: relative;
}
.section-newsletter h2 em { font-style: italic; color: var(--doux); }

.section-newsletter p {
  font-size: 13px;
  color: rgba(255,255,255,0.55);
  max-width: 520px;
  margin: 0 auto 40px;
  line-height: 1.8;
  position: relative;
}
.section-newsletter p span { color: var(--doux); }

.newsletter-form {
  display: flex;
  justify-content: center;
  gap: 0;
  max-width: 500px;
  margin: 0 auto 15px;
  position: relative;
}

.newsletter-form input {
  flex: 1;
  padding: 16px 24px;
  background: rgba(255,255,255,0.08);
  border: 1px solid rgba(255,255,255,0.2);
  border-right: none;
  color: white;
  font-family: 'Jost', sans-serif;
  font-size: 13px;
  outline: none;
  border-radius: 35px 0 0 35px;
  transition: border-color 0.3s;
}
.newsletter-form input::placeholder { color: rgba(255,255,255,0.35); }
.newsletter-form input:focus { border-color: var(--doux); }

.newsletter-form button {
  padding: 16px 30px;
  background: white;
  color: var(--brun);
  border: none;
  font-family: 'Jost', sans-serif;
  font-size: 11px;
  letter-spacing: 2px;
  text-transform: uppercase;
  cursor: pointer;
  border-radius: 0 35px 35px 0;
  transition: all 0.3s;
  white-space: nowrap;
}
.newsletter-form button:hover { background: var(--doux); color: white; }

.newsletter-note {
  font-size: 11px;
  color: rgba(255,255,255,0.3);
  position: relative;
}

/* ─── FOOTER ─── */
.site-footer {
  background: #1a0e0a;
  color: rgba(255,255,255,0.7);
  padding: 80px 60px 40px;
}

.footer-top {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 60px;
  margin-bottom: 60px;
  padding-bottom: 60px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}

.footer-brand .brand-name {
  font-family: 'Cormorant Garamond', serif;
  font-size: 22px;
  letter-spacing: 5px;
  text-transform: uppercase;
  color: white;
  margin-bottom: 18px;
}

.footer-brand p {
  font-size: 13px;
  line-height: 1.8;
  color: rgba(255,255,255,0.45);
  max-width: 250px;
  margin-bottom: 25px;
}

.footer-socials {
  display: flex;
  gap: 20px;
}
.footer-socials a {
  font-size: 11px;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: rgba(255,255,255,0.45);
  text-decoration: none;
  transition: color 0.3s;
}
.footer-socials a:hover { color: var(--doux); }

.footer-col h4 {
  font-size: 10px;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: rgba(255,255,255,0.4);
  margin-bottom: 20px;
}

.footer-col a {
  display: block;
  font-size: 13px;
  color: rgba(255,255,255,0.65);
  text-decoration: none;
  margin-bottom: 12px;
  transition: color 0.3s;
}
.footer-col a:hover { color: var(--doux); }

.footer-bottom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 15px;
}

.footer-bottom .copy {
  font-size: 11px;
  color: rgba(255,255,255,0.3);
}

.footer-bottom-links {
  display: flex;
  gap: 20px;
}
.footer-bottom-links a {
  font-size: 11px;
  color: rgba(255,255,255,0.3);
  text-decoration: none;
  transition: color 0.3s;
}
.footer-bottom-links a:hover { color: var(--doux); }

.footer-tags {
  font-size: 11px;
  color: rgba(255,255,255,0.3);
  letter-spacing: 1px;
}
</style>
</head>
<body>

<!-- BARRE TOP -->
<div class="top-bar">✨ Livraison offerte dès 50€ — Soins naturels made in France</div>

<!-- HEADER -->
<header class="site-header">
  <a href="index.php" class="header-logo">Aura</a>
  <nav class="header-nav">
    <a href="boutique.php">Collection</a>
    <a href="#">Journal</a>
    <a href="#">Philosophie</a>
    <a href="contact.php">Contact</a>
  </nav>
  <div class="header-icons">
    <a href="connexion.php">Connexion</a>
    <a href="panier.php" class="panier-link">Panier (0)</a>
  </div>
</header>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg-text">Aura</div>
  <div class="hero-circle"></div>
  <div class="hero-circle2"></div>

  <div class="hero-content">
    <div class="hero-eyebrow">Collection Printemps 2026</div>
    <h1>La science<br><em>de l'éclat</em><br>naturel.</h1>
    <p>Des formules bioactives conçues pour révéler la radiance naturelle de chaque couche de votre peau.</p>
    <div class="hero-cta">
      <a href="boutique.php" class="btn-hero-filled">Découvrir la collection</a>
      <a href="#" class="btn-hero">Notre histoire →</a>
    </div>
  </div>

  <div class="hero-product-float">
    <div class="prod-img">
      <img src="../image/huiles.jpg" alt="Soin AURA" style="width:100%; height:100%; object-fit:cover; border-radius:inherit;">
      <div class="hero-badge">
        <div class="hb-label">Bestseller</div>
        <div class="hb-val">Huile Glow</div>
        <div class="hb-price">38,00 €</div>
      </div>
    </div>
  </div>
</section>

<!-- PRODUITS -->
<section class="section-produits">
  <div class="section-head">
    <div class="left">
      <div class="eyebrow">Sélection</div>
      <h2>Essentiels du rituel</h2>
    </div>
    <a href="boutique.php">Voir tout →</a>
  </div>

  <div class="produits-grid">
    <?php
    $gradients = [
      'linear-gradient(145deg,#ecdad8,#c4909b)',
      'linear-gradient(145deg,#e4d4dc,#b09098)',
      'linear-gradient(145deg,#dce4d4,#90a888)',
      'linear-gradient(145deg,#f0e4d0,#c8a870)'
    ];
    $req = $pdo->query("SELECT * FROM produits LIMIT 4");
    $i = 0;
    while ($p = $req->fetch()):
      $gradient = $gradients[$i % 4];
      $i++;
    ?>
    <div class="produit-card">
      <a href="produit_details.php?id=<?php echo (int)$p['id']; ?>" style="text-decoration:none;">
        <div class="produit-card-img" style="background: <?php echo $gradient; ?>; position:relative;">
          <?php if ($i === 1 || $i === 3): ?>
            <span class="badge-best">Best-Seller</span>
          <?php endif; ?>
          <?php if (!empty($p['image'])): ?>
            <img src="../image/<?php echo htmlspecialchars($p['image']); ?>"
                 alt="<?php echo htmlspecialchars($p['nom']); ?>"
                 style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0; border-radius:15px;">
          <?php else: ?>
            <span class="img-text"><?php echo htmlspecialchars($p['nom']); ?></span>
          <?php endif; ?>
          <form action="../php/ajoutpanier.php" method="POST" style="position:absolute; bottom:14px; right:14px;">
            <input type="hidden" name="produit_nom" value="<?php echo htmlspecialchars($p['nom']); ?>">
            <input type="hidden" name="produit_prix" value="<?php echo $p['prix']; ?>">
            <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
            <input type="hidden" name="quantite" value="1">
            <button type="submit" class="btn-add-float">+</button>
          </form>
        </div>
        <div class="produit-cat">Soin Aura</div>
        <div class="produit-nom"><?php echo htmlspecialchars($p['nom']); ?></div>
        <div class="produit-prix">
          <span class="prix-actuel"><?php echo number_format($p['prix'], 2, ',', ' '); ?> €</span>
        </div>
      </a>
    </div>
    <?php endwhile; ?>
    <?php if ($i === 0): ?>
      <p style="color:rgba(240,232,228,0.4); font-style:italic; grid-column: span 4; text-align:center; padding:40px 0;">
        Aucun produit disponible pour le moment.
      </p>
    <?php endif; ?>
  </div>
</section>

<!-- PHILOSOPHIE -->
<section class="section-philo">
  <div class="philo-img">
    <img src="../image/rem.jpg" alt="Soin AURA" style="width:100%; height:100%; object-fit:cover; border-radius:inherit;">
  </div>
  <div class="philo-content">
    <div class="eyebrow">Notre Philosophie</div>
    <h2>L'alchimie entre<br>science <em>et lumière<br>naturelle</em></h2>
    <p>Chaque formule naît dans nos ateliers comme une partition précise — bioactive et conçue pour révéler ce que votre peau possède déjà : une radiance cellulaire unique.</p>
    <a href="#" class="btn-philo">Découvrir notre vision →</a>
  </div>
</section>

<!-- 4 ÉTAPES -->
<section class="section-etapes">
  <div class="etapes-eyebrow">Le Rituel</div>
  <h2>Quatre étapes vers la radiance</h2>
  <div class="etapes-grid">
    <div class="etape">
      <div class="etape-num">01</div>
      <h3>Purifier</h3>
      <p>Un nettoyant doux qui respecte la barrière cutanée naturelle.</p>
    </div>
    <div class="etape">
      <div class="etape-num">02</div>
      <h3>Préparer</h3>
      <p>Un tonique pour équilibrer le pH naturel de la peau.</p>
    </div>
    <div class="etape">
      <div class="etape-num">03</div>
      <h3>Traiter</h3>
      <p>Un sérum concentré en actifs biocompatibles pour l'éclat.</p>
    </div>
    <div class="etape">
      <div class="etape-num">04</div>
      <h3>Protéger</h3>
      <p>Un hydratant qui scelle et protège la radiance toute la journée.</p>
    </div>
  </div>
</section>

<!-- QUIZ -->
<section class="section-quiz">
  <div class="quiz-eyebrow">Diagnostic Personnalisé</div>
  <h2>Trouvez votre rituel</h2>
  <p>En 3 questions, découvrez les soins Aura qui correspondent à votre peau et vos besoins.</p>
  <div style="margin-bottom: 25px;">
    <span class="quiz-tag">✦ Quiz · 3 questions · 1 minute</span>
  </div>
  <a href="#" class="btn-quiz">Commencer le quiz →</a>
</section>

<!-- NEWSLETTER -->
<section class="section-newsletter">
  <div class="newsletter-eyebrow">Restez informée</div>
  <h2>Les secrets <em>d'AURA</em></h2>
  <p>Rituels, formules inédites, conseils d'experts — recevez l'essentiel chaque mois. <span>−15% sur votre première commande</span> à l'inscription.</p>
  <div class="newsletter-form">
    <input type="email" placeholder="votre@email.com">
    <button>S'abonner →</button>
  </div>
  <div class="newsletter-note">Désabonnement possible à tout moment.</div>
</section>

<!-- FOOTER -->
<footer class="site-footer">
  <div class="footer-top">
    <div class="footer-brand">
      <div class="brand-name">Aura Cosmétique</div>
      <p>L'alchimie entre la science dermatologique et les rituels de beauté. Chaque formule est une œuvre de précision cellulaire.</p>
      <div class="footer-socials">
        <a href="#">Instagram</a>
        <a href="#">TikTok</a>
        <a href="#">Pinterest</a>
      </div>
    </div>
    <div class="footer-col">
      <h4>Explorer</h4>
      <a href="boutique.php">Collection</a>
      <a href="#">Journal</a>
      <a href="#">Philosophie</a>
      <a href="contact.php">Contact</a>
    </div>
    <div class="footer-col">
      <h4>Mon Compte</h4>
      <a href="profil.php">Mon profil</a>
      <a href="historique_commandes.php">Mes commandes</a>
      <a href="gestion_adresses.php">Mes adresses</a>
      <a href="mes_paiements.php">Mes paiements</a>
    </div>
    <div class="footer-col">
      <h4>Informations</h4>
      <a href="#">Livraison offerte dès 50€</a>
      <a href="#">Retours sous 30 jours</a>
      <a href="#">Politique de retour</a>
      <a href="contact.php">contact@aura.fr</a>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="copy">© 2026 AURA Cosmétique. Tous droits réservés.</div>
    <div class="footer-bottom-links">
      <a href="#">CGV</a>
      <a href="#">Mentions légales</a>
      <a href="#">Confidentialité</a>
    </div>
    <div class="footer-tags">Vegan · Clean beauty · Fabriqué en France</div>
  </div>
</footer>

</body>
</html>