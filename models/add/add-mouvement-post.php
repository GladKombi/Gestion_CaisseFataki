<?php
// Connexion à la base de données
include '../../connexion/connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $date_mouvement = date('Y-m-d');
    $type_mouvement = $_POST['type_mouvement'];
    $montant = $_POST['montant'];
    $description = $_POST['description'];

    // Validation des données (ajoutez d'autres vérifications si nécessaire)
    if (empty($date_mouvement) || empty($type_mouvement) || empty($montant)) {
        $_SESSION['msg'] = "Tous les champs sont obligatoires.";
        header('Location: votre_page.php'); // Remplacez par la page de votre choix
        exit;
    }

    // Préparation de la requête SQL
    $sql = "INSERT INTO mouvement(date, type, montant, description) VALUES (:date_mouvement, :type_mouvement, :montant, :description)";
    $stmt = $pdo->prepare($sql);

    // Liaison des paramètres
    $stmt->bindParam(':date_mouvement', $date_mouvement);
    $stmt->bindParam(':type_mouvement', $type_mouvement);
    $stmt->bindParam(':montant', $montant);
    $stmt->bindParam(':description', $description);

    // Exécution de la requête
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Mouvement ajouté avec succès.";
    } else {
        $_SESSION['msg'] = "Erreur lors de l'ajout du mouvement.";
    }

    // Redirection
    header('Location: ../../mouvement.php'); // Remplacez par la page de votre choix
    exit;
}
