<?php
include '../../connexion/connexion.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $id = $_POST['id'];
    $nom = trim($_POST['nom']);
    $fonction = trim($_POST['fonction']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validation des entrées
    if (empty($nom) || empty($fonction) || empty($email)) {
        $_SESSION['msg'] = "Le nom, la fonction et l'email sont obligatoires.";
        header("Location: ../../views/user.php"); 
        exit();
    }

    // Vérification de l'unicité de l'email
    $query = "SELECT COUNT(*) FROM users WHERE mail = :email AND id != :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        $_SESSION['msg'] = "L'email existe déjà.";
        header("Location: ../../views/user.php"); 
        exit();
    }

    // Préparation de la requête de mise à jour
    $query = "UPDATE users SET nom = :nom, fonction = :fonction, mail = :email" . (empty($password) ? "" : ", pwd = :password") . " WHERE id = :id";
    $stmt = $pdo->prepare($query);

    // Lier les paramètres
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':fonction', $fonction);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':id', $id);

    // Si un nouveau mot de passe est fourni, le hacher et lier
    if (!empty($password)) {
       # $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bindParam(':password', $password);
    }

    // Exécution de la requête
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Utilisateur modifié avec succès.";
    } else {
        $_SESSION['msg'] = "Erreur lors de la modification de l'utilisateur.";
    }

    // Redirection vers la page de liste
    header("Location: ../../views/user.php"); 
    exit();
} else {
    $_SESSION['msg'] = "Échec de modification.";
    header("Location: ../../views/user.php"); 
    exit();
}