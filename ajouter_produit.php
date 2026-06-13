<?php
session_start();
include 'db.php';

// Sécurité : seul l'admin peut ajouter des produits
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header("Location: ../html/connexion.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // On récupère et nettoie les données
    $nom   = trim(htmlspecialchars($_POST['nom'] ?? ''));
    $prix  = floatval($_POST['prix'] ?? 0);
    $image = trim(htmlspecialchars($_POST['image'] ?? ''));

    // Validation : on vérifie que les champs ne sont pas vides
    if (empty($nom) || $prix <= 0 || empty($image)) {
        header("Location: ../html/admin.php?msg=champs_invalides");
        exit();
    }

    // On vérifie que le prix est raisonnable (entre 0.01 et 9999)
    if ($prix > 9999) {
        header("Location: ../html/admin.php?msg=prix_invalide");
        exit();
    }

    $stmt = $pdo->prepare("INSERT INTO produits (nom, prix, image) VALUES (?, ?, ?)");

    if ($stmt->execute([$nom, $prix, $image])) {
        header("Location: ../html/admin.php?success=1");
    } else {
        header("Location: ../html/admin.php?msg=erreur");
    }
    exit();
}

// Si accès direct sans POST, on retourne à l'admin
header("Location: ../html/admin.php");
exit();
?>