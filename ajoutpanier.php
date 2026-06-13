<?php
session_start();

if (isset($_POST['produit_nom']) && isset($_POST['produit_prix'])) {

    $id      = (int)($_POST['id'] ?? 0);
    $produit = htmlspecialchars(trim($_POST['produit_nom']));
    $prix    = floatval($_POST['produit_prix']);
    $qte     = isset($_POST['quantite']) ? max(1, (int)$_POST['quantite']) : 1;

    // Validation
    if ($id <= 0 || empty($produit) || $prix <= 0) {
        header("Location: ../html/boutique.php");
        exit();
    }

    // On initialise le panier si besoin
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = array();
    }

    // Si le produit existe déjà dans le panier, on incrémente la quantité
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]['quantite'] += $qte;
    } else {
        // Sinon on l'ajoute
        $_SESSION['panier'][$id] = array(
            'nom'      => $produit,
            'prix'     => $prix,
            'quantite' => $qte
        );
    }

    header("Location: ../html/panier.php");
    exit();

} else {
    header("Location: ../html/boutique.php");
    exit();
}
?>