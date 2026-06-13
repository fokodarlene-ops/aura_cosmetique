<?php
session_start();
include '../php/db.php';

// Sécurité Admin
if (!isset($_SESSION['admin_connecte'])) {
header("Location: connexion.php");
exit();
}

$commande_id = $_GET['id'] ?? null;

if (!$commande_id) {
header("Location: admin_commandes.php");
exit();
}

// 1. Récupérer les infos de la commande et du client
$stmt = $pdo->prepare("SELECT c.*, u.nom, u.email FROM commandes c
JOIN utilisateurs u ON c.utilisateur_id = u.id
WHERE c.id = ?");
$stmt->execute([$commande_id]);
$commande = $stmt->fetch();

// 2. Récupérer les articles de cette commande spécifique
// (On suppose que tu as une table 'ligne_commandes' ou 'details_commandes')
$stmtItems = $pdo->prepare("SELECT dc.*, p.nom as produit_nom FROM details_commandes dc
JOIN produits p ON dc.produit_id = p.id
WHERE dc.commande_id = ?");
$stmtItems->execute([$commande_id]);
$items = $stmtItems->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Détails Commande #<?php echo $commande_id; ?></title>
<link rel="stylesheet" href="../css/auth.css">
</head>
<body style="padding: 40px; background: #fdfaf9;">

<div class="login-box" style="max-width: 800px; width: 100%; text-align: left;">
<h1 style="font-family: 'Playfair Display'; color: #a36b77;">Commande #<?php echo $commande_id; ?></h1>
<p><strong>Client :</strong> <?php echo $commande['nom']; ?> (<?php echo $commande['email']; ?>)</p>
<p><strong>Date :</strong> <?php echo date('d/m/Y H:i', strtotime($commande['date_commande'])); ?></p>

<hr style="border: 0.5px solid #eee; margin: 20px 0;">

<h3>Articles commandés :</h3>
<table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
<thead>
<tr style="border-bottom: 2px solid #a36b77;">
<th>Produit</th>
<th>Prix Unitaire</th>
<th>Quantité</th>
<th>Sous-total</th>
</tr>
</thead>
<tbody>
<?php foreach ($items as $item): ?>
<tr style="border-bottom: 1px solid #eee;">
<td style="padding: 10px 0;"><?php echo $item['produit_nom']; ?></td>
<td><?php echo $item['prix_unitaire']; ?> €</td>
<td>x <?php echo $item['quantite']; ?></td>
<td><?php echo $item['prix_unitaire'] * $item['quantite']; ?> €</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<div style="text-align: right; font-size: 1.5rem; font-family: 'Montserrat';">
<strong>TOTAL : <?php echo $commande['total']; ?> €</strong>
</div>

<div style="margin-top: 30px;">
<a href="admin_commandes.php" style="color: #a36b77;">← Retour aux commandes</a>
</div>
</div>

</body>
</html>
