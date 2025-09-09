<?php
include('connexion.php');


$req = $conn->prepare("SELECT DISTINCT categorie FROM produit");
$req->execute();
$categories = $req->get_result();
$listeProduits = [];

while ($cat = $categories->fetch_assoc()) {
    $nomCat = $cat['categorie'];
    
    $reqProd = $conn->prepare("SELECT * FROM produit WHERE categorie = ?");
    $reqProd->bind_param("s", $nomCat);
    $reqProd->execute();
    $produits = $reqProd->get_result();
    
    $listeProduits[$nomCat] = $produits;

    $reqProd->close();
}

$req->close();
?>