<?php

session_start();

include('connexion.php');

if(isset($_POST['valider_demande_retour'])){

    $idClientVip = $_SESSION['idClientVip'];
    $email = $_SESSION['email'];
    $date_achat = $_POST['date_achat'];
    $anomalie = $_POST['anomalie'];
    $details = $_POST['details'];



    
    $req = $conn->prepare("INSERT INTO retour (date_achat,anomalie,details,idClientVip,email)
                 VALUES (?,?,?,?,?);");

    $req->bind_param('sssis', $date_achat, $anomalie, $details, $idClientVip, $email);
    $req->execute();
    $req->close();

    echo '<script>
            window.location.href = "../pages/conf_retour.php";
        </script>';
}

?>