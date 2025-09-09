<?php
session_start();
include('../php/connexion.php');


$req = $conn->prepare("SELECT * FROM commande");
$req->execute();
$assistance = $req->get_result();

$req->close();

function getNomPrenom($idClient){

    include('../php/connexion.php');
    $req = $conn->prepare("SELECT nom,prenom FROM client WHERE idClient = ?");
    $req->bind_param("i",$idClient);
    $req->execute();
    $nom = $req->get_result();
    $req->close();

    if ($row = $nom->fetch_assoc()) {
        return $row['nom'] . ' ' . $row['prenom'];
    }
}
function getIDProduit($idCmd){

    include('../php/connexion.php');
    $req = $conn->prepare("SELECT idProduit FROM produit_commande WHERE idCmd = ?");
    $req->bind_param("i",$idCmd);
    $req->execute();
    $ids = $req->get_result();
    $req->close();
    
    $prods = [];

    while ($row = $ids->fetch_assoc()) {
        $prods[] = $row['idProduit'];
    }

    return implode(' / ', $prods);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProtX - Commandes</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="shortcut icon" href="../img/favicon.png" type="image/x-icon">
</head>
<body>
    
    <section id="header">

        <a  id="gauche"><img src="../img/logo.png " alt="logo"></a>

        <div id="milieu">
            <ul id="navbar">
                <li><a href="./admin_commandes.php" class="active">Commandes</a></li>
                <li><a href="./admin_retour.php">Retour</a></li>
            </ul>
        </div>

        <div id="droite">
            <a href="seconnecter.php"><img src="../img/se-connecter.png" alt="connexion-img"></a>
            <?php if(isset($_SESSION['connected'])){ ?>
                <a href="seconnecter.php"><?php echo $_SESSION['prenom'] ?></a>
            <?php }?>
        </div>
        
        
    </section>

    <section id="liste-assistance">
        <h3>Les commandes</h3>
        <table>
            <thead>
                <tr>
                    <td>ID Commande</td>
                    <td>ID CLIENT</td>
                    <td>NOM PRENOM</td>
                    <td>TOTAL</td>
                    <td>ADRESSE</td>
                    <td>DATE DE COMMANDE</td>
                    <td>ID PRODUITS</td>
                </tr>
            </thead>
            
            <?php while($row = $assistance->fetch_assoc()) { ?>
        
                <tbody>
                    <tr>
                        <td><?php echo $row['idCmd']; ?></td>
                        <td><?php echo $row['idClient']; ?></td>
                        <td><?php echo getNomPrenom($row['idClient']); ?></td>
                        <td><?php echo $row['total']; ?> DA</td>
                        <td><?php echo $row['adresse']; ?></td>
                        <td><?php echo $row['dateCmd']; ?></td>
                        <td><?php echo getIDProduit($row['idCmd']); ?></td>
                    </tr>
                </tbody>

            <?php } ?>
  
        </table>
    </section>


    <footer>
        <section class="footer-content">
            <div class="col">
                <img class="logo" src="../img/logo-1.png" alt="Logo">
            </div>
                    
            <div class="col">
                <h4>Contact</h4>
                <p><strong>Téléphone :</strong> 05 12 34 56 78</p>
                <p><strong>e-mail :</strong> contact.protx@gmail.com</p>
            </div>

            <div class="col">
                <div class="follow">
                    <h4>Follow Us</h4>
                    <div class="icons">
                        <a href="https://web.facebook.com/profile.php?id=61575936148462"><img src="../img/facebook.png" alt="Facebook icon"></a>
                        <a href="https://www.instagram.com/protx_officiel/"><img src="../img/instagram.png" alt="instagram icon"></a>
                    </div>
                </div>
            </div>
        </section>
        
        <div class="copyright">
            <p>2025 © ProtX - Tous droits réservés</p>
        </div>
    </footer>
    <script src="../scripts/scripts.js"></script>
</body>
</html>