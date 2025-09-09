<?php
include('connexion.php');

$idProduit = $_GET['idProduit'];

$req = $conn->prepare("SELECT categorie FROM produit WHERE idProduit = ?");
$req->bind_param("i", $idProduit);
$req->execute();
$res = $req->get_result();

$row = $res->fetch_assoc();
$categorie = $row['categorie'];

$req_similaires = $conn->prepare("SELECT * FROM produit WHERE categorie = ? AND idProduit != ?");
$req_similaires->bind_param("si", $categorie, $idProduit);
$req_similaires->execute();
$prod = $req_similaires->get_result();

?>