<?php
# Connexion à la BD
include '../../connexion/connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);

    // Validation des données
    if (empty($nom) || empty($prenom) || empty($telephone)) {
        $_SESSION['msg'] = "Tous les champs sont obligatoires.";
        header("Location: ../views/clients.php"); // Redirigez vers la page appropriée
        exit();
    }

    // Préparation de la requête SQL
    $sql = "INSERT INTO clients (nom, prenom, telephone) VALUES (:nom, :prenom, :telephone)";
    $stmt = $pdo->prepare($sql);

    // Liaison des paramètres
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':prenom', $prenom);
    $stmt->bindParam(':telephone', $telephone);

    // Exécution de la requête
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Client enregistré avec succès.";
    } else {
        $_SESSION['msg'] = "Erreur lors de l'enregistrement du client.";
    }

    // Redirection
    header("Location: ../../views/client.php"); // Remplacez par la page de votre choix
    exit();
}
?>