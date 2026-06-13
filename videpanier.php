<?php
session_start();
unset($_SESSION['panier']); // On efface tout le panier d'un coup
header("Location: ../html/panier.php");
exit();
?>