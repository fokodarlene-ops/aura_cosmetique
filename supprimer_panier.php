<?php
session_start();

if (isset($_GET['index'])) {
$index = $_GET['index'];

// Si le produit existe dans le panier, on le supprime
if (isset($_SESSION['panier'][$index])) {
unset($_SESSION['panier'][$index]);

// Optionnel : on réorganise le tableau pour éviter les trous
$_SESSION['panier'] = array_values($_SESSION['panier']);
}
}

// On renvoie l'utilisateur vers le panier
header("Location: ../html/panier.php");
exit();
?>
