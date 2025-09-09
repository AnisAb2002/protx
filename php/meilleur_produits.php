<?php

include('connexion.php');

$req = $conn->prepare("SELECT * FROM produit WHERE idProduit=5 OR idProduit=12
        OR idProduit=6 OR idProduit=2 OR idProduit=19");

$req-> execute();

$meilleur_prod = $req->get_result();

?>