<?php
session_start();
include 'db.php';

// Sécurité : Vérifie si l'admin est connecté
if (!isset($_SESSION['user_nom'])) {
header("Location: ../html/connexion.php");
exit();
}

if (isset($_GET['id'])) {
$id = $_GET['id'];

// Requête SQL pour supprimer le produit spécifique
$sql = "DELETE FROM produits WHERE id = ?";
$stmt = $pdo->prepare($sql);

if ($stmt->execute([$id])) {
// Redirection vers l'admin après suppression
header("Location: ../html/admin.php?msg=supprime");
} else {
echo "Erreur lors de la suppression.";
}
}
?>
