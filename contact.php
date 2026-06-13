<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Contact | Aura Cosmétique</title>
<link rel="stylesheet" href="../css/auth.css">
</head>
<body>
<div class="login-container">
<div class="login-box">
<h1>NOUS ÉCRIRE</h1>
<p style="color: #a36b77; margin-bottom: 20px;">Une question sur votre rituel ?</p>

<form action="../php/envoi_contact.php" method="POST">
<input type="text" name="nom" placeholder="Votre nom" required>
<input type="email" name="email" placeholder="Votre e-mail" required>
<textarea name="message" placeholder="Votre message..." style="width: 100%; padding: 10px;
 margin-bottom: 15px; border-radius: 10px; border: 1px solid #ddd; min-height: 100px; 
 font-family: inherit;"></textarea>

<button type="submit" class="btn-login">ENVOYER</button>
</form>

<p><a href="boutique.php" style="margin-top: 15px; display: inline-block;">Retour aux produits</a></p>
</div>
</div>
</body>
</html>