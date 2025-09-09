<?php

session_start();

include('connexion.php');

if(isset($_POST['valider_demande_ass'])){

    $idClientVip = $_SESSION['idClientVip'];
    $email = $_SESSION['email'];
    $taille = $_POST['taille'];
    $poids = $_POST['poids'];
    $objectif = $_POST['objectif'];



    
    $req = $conn->prepare("INSERT INTO assistance (idClientVip,email,taille,poids,objectif)
                 VALUES (?,?,?,?,?);");

    $req->bind_param('isiis', $idClientVip, $email, $taille, $poids, $objectif);
    $req->execute();
    $req->close();

    echo '<script>
            window.location.href = "../pages/conf_assistance.php";
        </script>';
}

?>