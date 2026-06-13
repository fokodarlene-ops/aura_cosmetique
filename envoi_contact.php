<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Aura Cosmétique</title>
    <link rel="stylesheet" href="../css/auth.css">
    <style>
        .alert {
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
        .alert-error {
            background: #fce4ec;
            color: #c62828;
            border: 1px solid #f8bbd0;
        }
        .alert-warning {
            background: #fff3e0;
            color: #e65100;
            border: 1px solid #ffe0b2;
        }
        textarea {
            width: 100%;
            padding: 12px 15px;
            border-radius: 15px;
            border: 1px solid #f0f0f0;
            background: white;
            box-sizing: border-box;
            outline: none;
            font-family: 'Georgia', serif;
            min-height: 120px;
            resize: vertical;
            margin-bottom: 10px;
        }
        textarea:focus {
            border-color: #ffc0cb;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box" style="max-width: 480px; width: 100%;">

            <h1 class="brand-title">AURA COSMÉTIQUE</h1>
            <h2>Nous Écrire</h2>
            <p style="color: #a36b77; margin-bottom: 20px; font-size: 14px;">Une question sur votre rituel ?</p>

            <?php
            // Affichage des messages selon le paramètre URL
            if (isset($_GET['msg'])) {
                switch ($_GET['msg']) {
                    case 'succes':
                        echo '<div class="alert alert-success">✅ Votre message a bien été envoyé ! Nous vous répondrons très vite.</div>';
                        break;
                    case 'champs_vides':
                        echo '<div class="alert alert-warning">⚠️ Veuillez remplir tous les champs.</div>';
                        break;
                    case 'email_invalide':
                        echo '<div class="alert alert-error">❌ Adresse e-mail invalide.</div>';
                        break;
                    case 'erreur':
                        echo '<div class="alert alert-error">❌ Une erreur est survenue. Veuillez réessayer.</div>';
                        break;
                }
            }
            ?>

            <form action="../php/envoi_contact.php" method="POST">
                <div class="input-group">
                    <input type="text" name="nom" placeholder="Votre nom" required>
                </div>
                <div class="input-group">
                    <input type="email" name="email" placeholder="Votre e-mail" required>
                </div>
                <div class="input-group">
                    <textarea name="message" placeholder="Votre message..." required></textarea>
                </div>
                <button type="submit" class="btn-register">ENVOYER</button>
            </form>

            <p class="footer-text" style="margin-top: 20px;">
                <a href="boutique.php">← Retour aux produits</a>
            </p>

        </div>
    </div>
</body>
</html>