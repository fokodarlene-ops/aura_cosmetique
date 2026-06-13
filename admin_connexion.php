<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email     = trim($_POST['email'] ?? '');
    $mdp_saisi = $_POST['mot_de_passe'] ?? '';

    // Champs vides
    if (empty($email) || empty($mdp_saisi)) {
        header("Location: ../html/admin_login.php?msg=champs_vides");
        exit();
    }

    // Recherche de l'utilisateur
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Vérification mot de passe
    if ($user && password_verify($mdp_saisi, $user['mot_de_passe'])) {

        // Vérification rôle admin OBLIGATOIRE
        if (!isset($user['role']) || $user['role'] !== 'admin') {
            header("Location: ../html/admin_login.php?msg=acces_refuse");
            exit();
        }

        // Régénération session sécurisée
        session_regenerate_id(true);

        // Variables de session admin
        $_SESSION['user_id']        = $user['id'];
        $_SESSION['user_nom']       = $user['nom'];
        $_SESSION['admin_connecte'] = true;

        header("Location: ../html/admin.php");
        exit();

    } else {
        header("Location: ../html/admin_login.php?msg=identifiants_incorrects");
        exit();
    }

} else {
    header("Location: ../html/admin_login.php");
    exit();
}
?>