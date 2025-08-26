<?php
# Connexion à la BD
include '../../connexion/connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $id = $_POST['id'];
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);

    // Validation des données
    if (empty($id) || empty($nom) || empty($prenom) || empty($telephone)) {
        $_SESSION['msg'] = "Tous les champs sont obligatoires.";
        header("Location: ../views/clients.php"); // Redirigez vers la page appropriée
        exit();
    }

    // Préparation de la requête SQL
    $sql = "UPDATE clients SET nom = :nom, prenom = :prenom, telephone = :telephone WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    // Liaison des paramètres
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':prenom', $prenom);
    $stmt->bindParam(':telephone', $telephone);

    // Exécution de la requête
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Client modifié avec succès.";
    } else {
        $_SESSION['msg'] = "Erreur lors de la modification du client.";
    }

    // Redirection
    header("Location: ../../views/client.php"); // Remplacez par la page de votre choix
    exit();
}
?>