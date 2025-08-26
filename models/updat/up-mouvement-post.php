<?php
include '../../connexion/connexion.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données depuis le formulaire
    $id = $_POST['id'];
    $description = trim($_POST['description']);
    $montant = $_POST['montant'];
    $type_mouvement = $_POST['type_mouvement'];

    // Validation des entrées
    if (empty($id) || empty($description) || empty($montant) || empty($type_mouvement)) {
        $_SESSION['msg'] = "Tous les champs sont obligatoires.";
        header("Location: ../../views/mouvement.php"); // Redirigez vers la page appropriée
        exit();
    }

    // Préparation de la requête de mise à jour
    $query = "UPDATE mouvement SET description = :description, montant = :montant, type = :type WHERE id = :id";
    $stmt = $pdo->prepare($query);

    // Lier les paramètres
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':montant', $montant);
    $stmt->bindParam(':type', $type_mouvement);
    $stmt->bindParam(':id', $id);

    // Exécution de la requête
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Mouvement modifié avec succès.";
    } else {
        $_SESSION['msg'] = "Erreur lors de la modification du mouvement.";
    }

    // Redirection vers la page de liste
    header("Location: ../../views/mouvement.php");
    exit();
} else {
    $_SESSION['msg'] = "Echec de modification.";
    header("Location: ../../views/mouvement.php"); 
    exit();
}