<?php
if (isset($_GET["idCotisation"])) {
    $id = $_GET["idCotisation"];
    $getDataMod = $connexion->prepare("SELECT * FROM cotisation WHERE id=?");
    $getDataMod->execute([$id]);
    $tab = $getDataMod->fetch();
    $TypeModif=$tab["type"];
    $title = "Modifier Une cotisation"; ;
    $btn = "Modifier";
    $url = "../models/updat/up-cotisation-post.php?idCotisation=" . $id;
}
else {
    $btn = "Enregistrer";
    $url = "../models/add/add-Cotisation-post.php";
}

$statut= 0; 
# Selection des tous les mouvements de caisse 
$getData = $connexion->prepare("SELECT * FROM `mouvement` WHERE statut=?;");
$getData->execute([$statut]);
