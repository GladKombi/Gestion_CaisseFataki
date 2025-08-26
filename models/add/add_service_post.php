<?php
include '../../connexion/connexion.php'; // Assurez-vous que le chemin est correct

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $client_id = $_POST['client_id'];
    $date = date('Y-m-d');
    $description = trim($_POST['description']);
    $montant = $_POST['montant'];

    // Validation des entrées
    if (empty($client_id) || empty($date) || empty($description) || empty($montant)) {
        $_SESSION['msg'] = "Tous les champs sont obligatoires.";
        header("Location: ../../views/services.php"); // Redirigez vers la page appropriée
        exit();
    }

    // Préparation de la requête d'insertion
    $query = "INSERT INTO services (date, client,  description, montant, statut) VALUES (:date, :client_id,  :description, :montant, 0)";
    $stmt = $pdo->prepare($query);

    // Lier les paramètres
    $stmt->bindParam(':client_id', $client_id);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':montant', $montant);

    // Exécution de la requête
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Service ajouté avec succès.";
    } else {
        $_SESSION['msg'] = "Erreur lors de l'ajout du service.";
    }

    // Redirection vers la page de liste
    header("Location: ../../views/services.php"); // Changez ce chemin
    exit();
} else {
    $_SESSION['msg'] = "Méthode de requête non valide.";
    header("Location: ../../views/services.php"); // Redirigez vers la page appropriée
    exit();
}