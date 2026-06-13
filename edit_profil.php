<?php
session_start();
include '../php/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

$id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Traitement de la mise à jour
if (isset($_POST['update_profile'])) {
    $nom   = trim(htmlspecialchars($_POST['nom'] ?? ''));
    $email = trim($_POST['email'] ?? '');

    if (empty($nom) || empty($email)) {
        $message = "Veuillez remplir tous les champs.";
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Adresse e-mail invalide.";
        $message_type = 'error';
    } else {
        // Vérifier que l'email n'est pas déjà utilisé par quelqu'un d'autre
        $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ? AND id != ?");
        $check->execute([$email, $id]);
        if ($check->fetch()) {
            $message = "Cette adresse e-mail est déjà utilisée.";
            $message_type = 'error';
        } else {
            $email = htmlspecialchars($email);
            $update = $pdo->prepare("UPDATE utilisateurs SET nom = ?, email = ? WHERE id = ?");
            if ($update->execute([$nom, $email, $id])) {
                $_SESSION['user_nom'] = $nom;
                $message = "Profil mis à jour avec succès ! ✨";
                $message_type = 'success';
            } else {
                $message = "Une erreur est survenue.";
                $message_type = 'error';
            }
        }
    }
}

// Récupérer les infos actuelles
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon Profil | AURA</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
    :root {
        --rose:  #a36b77;
        --doux:  #c4909b;
        --creme: #1a0e0a;
        --brun:  #2c1810;
        --gris:  #231208;
        --texte: #f0e8e4;
        --muted: rgba(240,232,228,0.45);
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
    }

    .page-header .eyebrow {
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

    /* ─── MESSAGES ─── */
    .alert {
        padding: 14px 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-success {
        background: rgba(56,142,60,0.12);
        color: #81c784;
        border: 1px solid rgba(56,142,60,0.2);
    }

    .alert-error {
        background: rgba(198,40,40,0.1);
        color: #e57373;
        border: 1px solid rgba(198,40,40,0.2);
    }

    /* ─── FORMULAIRE ─── */
    .form-card {
        background: var(--brun);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 40px;
        max-width: 600px;
    }

    .form-card h2 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 22px;
        font-style: italic;
        color: var(--texte);
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border);
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        font-size: 10px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--doux);
        margin-bottom: 10px;
    }

    .form-input {
        width: 100%;
        padding: 14px 18px;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(163,107,119,0.2);
        border-radius: 10px;
        color: var(--texte);
        font-family: 'Jost', sans-serif;
        font-size: 14px;
        outline: none;
        transition: border-color 0.3s;
    }

    .form-input:focus {
        border-color: var(--doux);
        background: rgba(255,255,255,0.06);
    }

    .form-input::placeholder { color: var(--muted); }

    .form-actions {
        display: flex;
        gap: 15px;
        align-items: center;
        margin-top: 35px;
        padding-top: 25px;
        border-top: 1px solid var(--border);
    }

    .btn-save {
        padding: 13px 35px;
        background: var(--rose);
        color: white;
        border: none;
        border-radius: 25px;
        font-family: 'Jost', sans-serif;
        font-size: 11px;
        letter-spacing: 2px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 6px 20px rgba(163,107,119,0.3);
    }
    .btn-save:hover { background: #8a5a66; transform: translateY(-2px); }

    .btn-cancel {
        color: var(--muted);
        text-decoration: none;
        font-size: 11px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        transition: color 0.3s;
        border-bottom: 1px solid rgba(240,232,228,0.15);
        padding-bottom: 2px;
    }
    .btn-cancel:hover { color: var(--texte); }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 900px) {
        .dashboard { grid-template-columns: 1fr; }
        .sidebar { position: static; height: auto; }
        .main-content { padding: 30px 20px; }
        .form-card { padding: 25px 20px; }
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
            <a href="edit_profil.php" class="menu-item active">
                <span class="icon">👤</span> Mes Informations
            </a>
            <a href="gestion_adresses.php" class="menu-item">
                <span class="icon">📍</span> Mes Adresses
            </a>
            <a href="historique_commandes.php" class="menu-item">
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
            <div class="eyebrow">Mon Compte</div>
            <h1>Mes Informations</h1>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message_type === 'success' ? '✅' : '❌'; ?>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="form-card">
            <h2>Modifier mon profil</h2>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Nom complet</label>
                    <input type="text"
                           name="nom"
                           class="form-input"
                           value="<?php echo htmlspecialchars($user['nom']); ?>"
                           placeholder="Votre nom complet"
                           required>
                </div>

                <div class="form-group">
                    <label>Adresse E-mail</label>
                    <input type="email"
                           name="email"
                           class="form-input"
                           value="<?php echo htmlspecialchars($user['email']); ?>"
                           placeholder="Votre adresse e-mail"
                           required>
                </div>

                <div class="form-actions">
                    <button type="submit" name="update_profile" class="btn-save">
                        Enregistrer les modifications
                    </button>
                    <a href="profil.php" class="btn-cancel">Annuler</a>
                </div>
            </form>
        </div>

    </main>
</div>

</body>
</html>