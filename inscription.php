<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$nom = $_POST['nom'];
$email = $_POST['email'];
$mdp = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

try {
$sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (:nom, :email, :mdp, :role)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
'nom' => $nom,
'email' => $email,
'mdp' => $mdp,
'role' => 'client'
]);

header("Location: ../html/connexion.php?success=1");
exit();
} catch (PDOException $e) {
// Affiche la vraie erreur retournée par MySQL au lieu du texte fixe
echo "Erreur SQL : " . $e->getMessage();
}
}
?>
