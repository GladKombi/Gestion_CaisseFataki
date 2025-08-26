<?php
include '../../connexion/connexion.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $nom = trim($_POST['nom']);
    $fonction = trim($_POST['fonction']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validation des entrées
    if (empty($nom) || empty($fonction) || empty($email) || empty($password)) {
        $_SESSION['msg'] = "Tous les champs sont obligatoires.";
        header("Location: ../../views/user.php"); 
        exit();
    }

    // Vérification de l'unicité de l'email
    $query = "SELECT COUNT(*) FROM users WHERE mail = :email";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        $_SESSION['msg'] = "L'email existe déjà.";
        header("Location: ../../views/user.php"); 
        exit();
    }

    // Hachage du mot de passe
    #$hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Préparation de la requête d'insertion
    $query = "INSERT INTO users (nom, fonction, mail, pwd) VALUES (:nom, :fonction, :email, :password)";
    $stmt = $pdo->prepare($query);

    // Lier les paramètres
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':fonction', $fonction);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);

    // Exécution de la requête
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Utilisateur ajouté avec succès.";
    } else {
        $_SESSION['msg'] = "Erreur lors de l'ajout de l'utilisateur.";
    }

    // Redirection vers la page de liste
    header("Location: ../../views/user.php"); 
    exit();
} else {
    $_SESSION['msg'] = "Échec d'enregistrement.";
    header("Location: ../../views/user.php"); 
    exit();
}