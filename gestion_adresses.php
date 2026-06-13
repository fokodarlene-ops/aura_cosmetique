<?php
session_start();
include '../php/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: connexion.php'); exit(); }
$user_id = $_SESSION['user_id'];

// Ajouter une adresse
if (isset($_POST['ajouter'])) {
    $rue = trim(htmlspecialchars($_POST['rue'] ?? ''));
    $code_postal = trim(htmlspecialchars($_POST['code_postal'] ?? ''));
    $ville = trim(htmlspecialchars($_POST['ville'] ?? ''));
    if ($rue && $code_postal && $ville) {
        $pdo->prepare("INSERT INTO adresses (utilisateur_id, rue, code_postal, ville) VALUES (?, ?, ?, ?)")
            ->execute([$user_id, $rue, $code_postal, $ville]);
    }
    header('Location: gestion_adresses.php?success=1'); exit();
}

// Supprimer une adresse
if (isset($_GET['supprimer'])) {
    $pdo->prepare("DELETE FROM adresses WHERE id = ? AND utilisateur_id = ?")
        ->execute([(int)$_GET['supprimer'], $user_id]);
    header('Location: gestion_adresses.php?deleted=1'); exit();
}

// Récupérer adresses + user
$adresses = $pdo->prepare("SELECT * FROM adresses WHERE utilisateur_id = ? ORDER BY id DESC");
$adresses->execute([$user_id]); $adresses = $adresses->fetchAll();
$stmt_user = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?"); $stmt_user->execute([$user_id]); $user = $stmt_user->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Adresses | AURA</title>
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
    .page-header { margin-bottom: 35px; display: flex; justify-content: space-between; align-items: flex-end; }
    .page-header .eyebrow { font-size: 10px; letter-spacing: 3px; text-transform: uppercase; color: rgba(196,144,155,0.5); margin-bottom: 8px; }
    .page-header h1 { font-family: 'Cormorant Garamond', serif; font-size: 36px; font-weight: 300; font-style: italic; color: #f0e8e4; }

    /* Alertes */
    .alert { padding: 13px 18px; border-radius: 10px; margin-bottom: 25px; font-size: 13px; }
    .alert-success { background: rgba(56,142,60,0.12); color: #81c784; border: 1px solid rgba(56,142,60,0.2); }

    /* Grille adresses */
    .adresses-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 15px; margin-bottom: 30px; }

    .adresse-card {
        background: rgba(20,8,12,0.7);
        border: 1px solid rgba(163,107,119,0.12);
        border-radius: 14px;
        padding: 22px 24px;
        position: relative;
        transition: all 0.3s;
    }
    .adresse-card:hover { border-color: rgba(163,107,119,0.3); }

    .adresse-card .addr-icon { font-size: 20px; margin-bottom: 12px; }
    .adresse-card .addr-rue { font-size: 15px; color: #f0e8e4; margin-bottom: 5px; }
    .adresse-card .addr-ville { font-size: 13px; color: rgba(240,232,228,0.4); }

    .btn-supprimer {
        position: absolute; top: 15px; right: 15px;
        background: none; border: 1px solid rgba(198,40,40,0.2);
        color: rgba(229,115,115,0.4); border-radius: 8px;
        padding: 5px 10px; font-size: 11px; cursor: pointer;
        transition: all 0.3s; text-decoration: none;
        font-family: 'Jost', sans-serif;
    }
    .btn-supprimer:hover { background: rgba(198,40,40,0.1); color: #e57373; }

    /* Formulaire ajout */
    .form-card {
        background: rgba(20,8,12,0.7);
        border: 1px solid rgba(163,107,119,0.1);
        border-radius: 16px;
        padding: 30px 35px;
        max-width: 600px;
    }

    .form-card h2 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 20px; font-style: italic; color: #f0e8e4;
        margin-bottom: 25px; padding-bottom: 15px;
        border-bottom: 1px solid rgba(163,107,119,0.08);
    }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: rgba(196,144,155,0.5); margin-bottom: 8px; }
    .form-input { width: 100%; padding: 12px 15px; background: rgba(255,255,255,0.03); border: 1px solid rgba(163,107,119,0.18); border-radius: 10px; color: #f0e8e4; font-family: 'Jost', sans-serif; font-size: 14px; outline: none; transition: all 0.3s; }
    .form-input:focus { border-color: rgba(196,144,155,0.5); background: rgba(255,255,255,0.05); }
    .form-input::placeholder { color: rgba(240,232,228,0.2); }

    .form-row { display: grid; grid-template-columns: 1fr 2fr; gap: 15px; }

    .btn-save { padding: 12px 30px; background: #a36b77; color: white; border: none; border-radius: 25px; font-family: 'Jost', sans-serif; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; cursor: pointer; transition: all 0.3s; box-shadow: 0 5px 18px rgba(163,107,119,0.28); margin-top: 10px; }
    .btn-save:hover { background: #8a5a66; transform: translateY(-1px); }

    .empty-msg { font-family: 'Cormorant Garamond', serif; font-style: italic; color: rgba(240,232,228,0.2); font-size: 15px; padding: 20px 0; }

    @media (max-width: 900px) { .dashboard { grid-template-columns: 1fr; } .sidebar { position: static; height: auto; } .main-content { padding: 30px 20px; } .form-row { grid-template-columns: 1fr; } }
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
            <a href="gestion_adresses.php" class="menu-item active"><span class="icon">📍</span> Mes Adresses</a>
            <a href="historique_commandes.php" class="menu-item"><span class="icon">🛍️</span> Mes Commandes</a>
            <a href="mes_paiements.php" class="menu-item"><span class="icon">💳</span> Mes Paiements</a>
        </nav>
        <a href="../php/deconnexion.php" class="sidebar-deconnexion">Déconnexion</a>
    </aside>
    <main class="main-content">
        <div class="page-header">
            <div>
                <div class="eyebrow">Mon Compte</div>
                <h1>Mes Adresses</h1>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">✅ Adresse ajoutée avec succès !</div>
        <?php endif; ?>
        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success">✅ Adresse supprimée.</div>
        <?php endif; ?>

        <!-- Adresses existantes -->
        <?php if (empty($adresses)): ?>
            <p class="empty-msg">Aucune adresse enregistrée pour le moment.</p>
        <?php else: ?>
        <div class="adresses-grid">
            <?php foreach ($adresses as $adr): ?>
            <div class="adresse-card">
                <div class="addr-icon">📍</div>
                <div class="addr-rue"><?php echo htmlspecialchars($adr['rue']); ?></div>
                <div class="addr-ville"><?php echo htmlspecialchars($adr['code_postal'].' '.$adr['ville']); ?></div>
                <a href="gestion_adresses.php?supprimer=<?php echo (int)$adr['id']; ?>"
                   class="btn-supprimer"
                   onclick="return confirm('Supprimer cette adresse ?')">✕</a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Formulaire ajout -->
        <div class="form-card">
            <h2>+ Ajouter une adresse</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Rue et numéro</label>
                    <input type="text" name="rue" class="form-input" placeholder="Ex : 12 rue des Lilas" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Code Postal</label>
                        <input type="text" name="code_postal" class="form-input" placeholder="75001" required>
                    </div>
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="ville" class="form-input" placeholder="Paris" required>
                    </div>
                </div>
                <button type="submit" name="ajouter" class="btn-save">Enregistrer l'adresse</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>