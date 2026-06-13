<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../html/connexion.php');
    exit();
}

if (empty($_SESSION['panier'])) {
    header('Location: ../html/panier.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupération des infos de livraison et paiement
$rue         = trim(htmlspecialchars($_POST['rue'] ?? ''));
$code_postal = trim(htmlspecialchars($_POST['code_postal'] ?? ''));
$ville       = trim(htmlspecialchars($_POST['ville'] ?? ''));
$livraison   = $_POST['livraison'] ?? 'standard';
$paiement    = $_POST['paiement'] ?? 'carte';

// Calcul total
$total = 0;
foreach ($_SESSION['panier'] as $item) {
    $total += floatval($item['prix']) * intval($item['quantite']);
}

// Frais de livraison
$frais_livraison = 0;
if ($livraison === 'express') {
    $frais_livraison = 9.90;
} elseif ($livraison === 'standard' && $total < 50) {
    $frais_livraison = 4.90;
}

$total_final = $total + $frais_livraison;

// Sauvegarde adresse si nouvelle
if ($rue && $code_postal && $ville) {
    $check = $pdo->prepare("SELECT id FROM adresses WHERE utilisateur_id = ? AND rue = ?");
    $check->execute([$user_id, $rue]);
    if (!$check->fetch()) {
        $pdo->prepare("INSERT INTO adresses (utilisateur_id, rue, code_postal, ville) VALUES (?, ?, ?, ?)")
            ->execute([$user_id, $rue, $code_postal, $ville]);
    }
}

try {
    $pdo->beginTransaction();

    // Insérer la commande
    $stmt = $pdo->prepare("INSERT INTO commandes (utilisateur_id, total, statut, date_commande, livraison, paiement) 
                           VALUES (?, ?, 'En attente', NOW(), ?, ?)");

    // Vérifier si les colonnes livraison/paiement existent
    try {
        $stmt->execute([$user_id, $total_final, $livraison, $paiement]);
    } catch (PDOException $e) {
        // Si les colonnes n'existent pas encore, on insère sans elles
        $stmt2 = $pdo->prepare("INSERT INTO commandes (utilisateur_id, total, statut, date_commande) VALUES (?, ?, 'En attente', NOW())");
        $stmt2->execute([$user_id, $total_final]);
    }

    $commande_id = $pdo->lastInsertId();

    // Insérer les détails
    $stmt_detail = $pdo->prepare("INSERT INTO details_commandes (commande_id, produit_nom, prix_unitaire, quantite) VALUES (?, ?, ?, ?)");
    foreach ($_SESSION['panier'] as $item) {
        $stmt_detail->execute([
            $commande_id,
            $item['nom'],
            floatval($item['prix']),
            intval($item['quantite'])
        ]);
    }

    $pdo->commit();

    // Vider le panier
    $_SESSION['panier'] = [];

    header("Location: ../html/confirmation.php?id=" . $commande_id);
    exit();

} catch (PDOException $e) {
    $pdo->rollBack();
    header("Location: ../html/checkout.php?erreur=1");
    exit();
}
?>