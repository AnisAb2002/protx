<?php
session_start();
include('../php/connexion.php');


$req = $conn->prepare("SELECT * FROM assistance");
$req->execute();
$assistance = $req->get_result();

$req->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProtX - Assistance</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="shortcut icon" href="../img/favicon.png" type="image/x-icon">
</head>
<body>
    
    <section id="header">

        <a  id="gauche"><img src="../img/logo.png " alt="logo"></a>

        <div id="milieu">
            <ul id="navbar">
                <li><a href="./assist.php" class="active">Assistance</a></li>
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
        <table>
            <thead>
                <tr>
                    <td>ID Assistance</td>
                    <td>ID CLIENT VIP</td>
                    <td>EMAIL</td>
                    <td>TAILE (cm)</td>
                    <td>POIDS (kg)</td>
                    <td>Objectif</td>
                </tr>
            </thead>
            
            <?php while($row = $assistance->fetch_assoc()) { ?>
        
                <tbody>
                    <tr>
                        <td><?php echo $row['idAssistance']; ?></td>
                        <td><?php echo $row['idClientVip']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['taille']; ?></td>
                        <td><?php echo $row['poids']; ?></td>
                        <td><?php echo $row['objectif']; ?></td>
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