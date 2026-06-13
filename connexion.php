<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['mot_de_passe'] ?? '';

    // Champs vides
    if (empty($email) || empty($mdp)) {
        header("Location: ../html/connexion.php?msg=champs_vides");
        exit();
    }

    // Email valide
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../html/connexion.php?msg=email_invalide");
        exit();
    }

    // Recherche utilisateur
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Vérification mot de passe
    if ($user && password_verify($mdp, $user['mot_de_passe'])) {

        session_regenerate_id(true);

        $_SESSION['user_id']  = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];

        // Redirection selon le rôle
        if ($user['role'] === 'admin') {
            $_SESSION['admin_connecte'] = true;
            header("Location: ../html/admin.php");
        } else {
            header("Location: ../html/index.php");
        }
        exit();

    } else {
        header("Location: ../html/connexion.php?msg=identifiants_incorrects");
        exit();
    }

} else {
    header("Location: ../html/connexion.php");
    exit();
}
?>