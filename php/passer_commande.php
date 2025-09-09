<?php

session_start();

include('connexion.php');
include('../pages/panier.php');

if(isset($_POST['valider_commande'])){

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $tel = $_POST['tel'];
    $adresse = $_POST['adresse'];
    $total = $_SESSION['total'];
    $dateCmd = date('Y-m-d H:i:s');


    //client inforamtion dans la table client

            

            // verifier si le client existe déjà avec nom, prénom, téléphone
            $verif = $conn->prepare("SELECT idClient FROM client WHERE nom = ? AND prenom = ? AND numTel = ?");
            $verif->bind_param('sss', $nom, $prenom, $tel);
            $verif->execute();
            $verif->store_result();

            if ($verif->num_rows > 0) {
                // si client existe on récupère l'id
                $verif->bind_result($idClient);
                $verif->fetch();
            } else {
                
                $req = $conn->prepare("INSERT INTO client (nom, prenom, numTel, adresse) VALUES (?, ?, ?, ?);");
                $req->bind_param('ssss', $nom, $prenom, $tel, $adresse);
                $req->execute();
                $idClient = $req->insert_id;
                $req->close();
            }
            $verif->close();



    //commande information dans la table commande 

            $req = $conn->prepare("INSERT INTO commande (total,idClient,adresse,dateCmd)
                                    VALUES(?,?,?,?); ");
            $req->bind_param('iiss',$total,$idClient,$adresse,$dateCmd);
            $req->execute();
            $idCmd = $req->insert_id;

            $req->close();
    
    

    //information depuis panier

            foreach($_SESSION['panier'] as $key=>$value){
                $produit = $_SESSION['panier'][$key];

                $idProduit = $produit['idProduit'];
                $nomProduit = $produit['nomProduit'];
                $imageProduit = $produit['image'];
                $prixUnitaire = $produit['prix'];
                $quantite = $produit['quantite'];

//information des produits commande dans la table produit_commande
                $req = $conn->prepare("INSERT INTO produit_commande (idCmd,idProduit,nomProduit,image,prixUnitaire,quantite,idClient,dateCmd)
                                    VALUES(?,?,?,?,?,?,?,?); ");
                $req->bind_param('iissiiis',$idCmd,$idProduit,$nomProduit,$imageProduit,$prixUnitaire,$quantite,$idClient,$dateCmd);
                $req->execute();

                
                $req->close();
            }







    




    //vider panier
        unset($_SESSION['panier']);
        calculTotalPanier();
        $_SESSION['panier'];

    //informer l'utilisateur

    
    echo '<script>
            window.location.href = "../index.php";
            alert("Votre commande a été ajoutée");
        </script>';
}

?>